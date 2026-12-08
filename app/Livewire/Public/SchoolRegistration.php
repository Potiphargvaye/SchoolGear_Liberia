<?php


namespace App\Livewire\Public;

use App\Mail\NewSchoolRegistrationAlert;
use App\Mail\SchoolRegistrationConfirmation;
use App\Models\School;
use App\Models\User;
use App\Services\RegistrationIdService;
use App\Support\AfricanPhoneCountries;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;   // ← ADD THIS LINE



class SchoolRegistration extends Component
{
    use WithFileUploads;
    public int $step = 1;

    // Step 1 — School Information
    public $school_name;
    public $short_name;
    public $id_prefix;
    public $school_email;
    public $phone;
    public string $phoneCountry = AfricanPhoneCountries::DEFAULT_COUNTRY;
    public string $phoneNational = '';
    public $address;
    public $country = 'Liberia';
    public $city;
    public $logo;              // ← ADD THIS LINE


    // Step 2 — School Owner Details
    public $owner_name;
    public $owner_email;
    public $owner_password;
    public $owner_password_confirmation;

    public bool $submitting = false;

    protected function rulesForStep(int $step): array
    {
        $phoneCountries = $step === 1 ? $this->africanPhoneCountries() : [];

        $rules = match ($step) {
            1 => [
                'school_name' => 'required|string|max:255',
                'short_name' => 'nullable|string|max:20',
                'id_prefix' => 'nullable|string|max:8|regex:/^[A-Z0-9]{2,8}$/|not_in:SGL,ADMIN,TEST,STAFF,STU|unique:schools,id_prefix',
                'school_email' => 'required|email|unique:schools,email',
                'phone' => $phoneCountries
                    ? ['nullable', 'string', 'max:30', 'regex:/^\+[1-9]\d{6,14}$/']
                    : 'nullable|string|max:30',
                'address' => 'nullable|string|max:255',
                'country' => 'nullable|string|max:100',
                'city' => 'nullable|string|max:100',
                'logo' => 'nullable|image|max:2048',           // ← ADD THIS LINE
            ],
            2 => [
                'owner_name' => 'required|string|max:255',
                'owner_email' => 'required|email|unique:users,email',
                'owner_password' => 'required|min:8|confirmed',
            ],
            default => [],
        };

        if ($phoneCountries) {
            $rules['phoneCountry'] = ['required', Rule::in(array_column($phoneCountries, 'code'))];
            $rules['phoneNational'] = ['nullable', 'string', 'max:15', 'regex:/^\d+$/'];
        }

        return $rules;
    }

    public function nextStep(): void
    {
        $this->validate($this->rulesForStep($this->step));

        if ($this->step === 1) {
            $this->updatePhoneFromPicker();
        }

        $this->step++;
    }

    public function previousStep(): void
    {
        $this->step--;
    }
    public function updatedLogo()   // ← ADD THIS WHOLE METHOD
    {
        $this->validateOnly('logo', [
            'logo' => 'nullable|image|max:2048',
        ]);
    }

    public function updatedIdPrefix(): void
    {
        $this->id_prefix = strtoupper(trim((string) $this->id_prefix));
    }

    public function register()
    {
        // Re-validate everything on final submit, in case of tampering
        // or the user navigating steps out of order.
        $this->validate(array_merge($this->rulesForStep(1), $this->rulesForStep(2)));
        $this->updatePhoneFromPicker();

        $this->submitting = true;

        // Move logo store outside the retry loop so a file is stored only once.
        $logoPath = $this->logo ? $this->logo->store('schools/logos', 'public') : null;

        $retried = false;
        while (true) {
            try {
                [$school, $owner] = DB::transaction(function () use ($logoPath) {
            $service = new RegistrationIdService();

            // Resolve prefix BEFORE School::create — inside the same transaction.
            $prefix = $service->resolvePrefix(
                null,
                $this->id_prefix ?: null,
                $this->school_name,
                $this->short_name
            );

            $school = School::create([
                'registration_id' => $service->generateForSchool(),
                'school_name' => $this->school_name,
                'short_name' => $this->short_name ?: null,
                'id_prefix' => $prefix,
                'email' => $this->school_email,
                'phone' => $this->phone,
                'address' => $this->address,
                'country' => $this->country ?: 'Liberia',
                'city' => $this->city,
                'logo' => $logoPath,
                'trial_start_date' => now()->toDateString(),
                'trial_end_date' => now()->addDays(School::FREE_TRIAL_DAYS)->toDateString(),
                'subscription_status' => 'trial',
                'status' => 'active',
            ]);

            $owner = User::create([
                'school_id' => $school->id,
                'registration_id' => $service->generateForStaff($school->id),
                'name' => $this->owner_name,
                'email' => $this->owner_email,
                'password' => Hash::make($this->owner_password),
                'status' => 'active',
                'created_by' => null, // self-registered — no admin account created this
            ]);

            $owner->assignRole('Owner');

            $school->owner_user_id = $owner->id;
            $school->save();

            return [$school, $owner];
                });
                break;
            } catch (\Illuminate\Database\QueryException $e) {
                if ($retried || ! str_contains($e->getMessage(), 'schools_id_prefix_unique')) {
                    throw $e;
                }
                $retried = true;
                $this->id_prefix = null;
            }
        }

        try {
            Mail::to($owner->email)->send(new SchoolRegistrationConfirmation($school, $owner));
        } catch (\Throwable $e) {
            Log::error('School registration confirmation email failed', [
                'school_registration_id' => $school->registration_id,
                'error' => $e->getMessage(),
            ]);
        }

        try {
            $notifyAddress = config('mail.school_registration_notify_address');

            if (! $notifyAddress) {
                throw new \RuntimeException('No school registration notification recipient is configured.');
            }

            Mail::to($notifyAddress)->send(new NewSchoolRegistrationAlert($school, $owner));
        } catch (\Throwable $e) {
            Log::error('New school registration alert email failed', [
                'school_registration_id' => $school->registration_id,
                'error' => $e->getMessage(),
            ]);
        }

        // Reuses the login page's existing session('status') banner —
        // no changes needed to login.blade.php.
        session()->flash('success', 'Registration successful! Your school account has been created. You can now log in.');

        return redirect()->route('login');
    }

    public function render()
    {
        $africanPhoneCountries = $this->africanPhoneCountries();
        $selectedPhoneCountry = collect($africanPhoneCountries)->firstWhere('code', $this->phoneCountry)
            ?? collect($africanPhoneCountries)->firstWhere('code', AfricanPhoneCountries::DEFAULT_COUNTRY);

        return view('livewire.public.school-registration', [
            'africanPhoneCountries' => $africanPhoneCountries,
            'selectedPhoneCountry' => $selectedPhoneCountry,
            'phoneCountryPickerAvailable' => (bool) $africanPhoneCountries && (bool) $selectedPhoneCountry,
        ]);
    }

    public function selectPhoneCountry(string $code): void
    {
        $country = collect($this->africanPhoneCountries())->firstWhere('code', $code);

        if ($country) {
            $this->phoneCountry = $country['code'];
        }
    }

    private function updatePhoneFromPicker(): void
    {
        $phoneCountries = $this->africanPhoneCountries();

        if (! $phoneCountries || $this->phoneNational === '') {
            if ($phoneCountries) {
                $this->phone = null;
            }

            return;
        }

        $selectedCountry = collect($phoneCountries)->firstWhere('code', $this->phoneCountry);
        $this->phone = $selectedCountry['dial_code'] . ltrim($this->phoneNational, '0');
        $this->validate([
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+[1-9]\d{6,14}$/'],
        ]);
    }

    private function africanPhoneCountries(): array
    {
        return app(AfricanPhoneCountries::class)->all();
    }
}
