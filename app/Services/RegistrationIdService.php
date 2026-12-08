<?php

namespace App\Services;

use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RegistrationIdService
{
    /**
     * Generate the next unique Student Registration ID.
     *
     * Format: {PREFIX}{YEAR}/{0001} — e.g. EMMMBHS2026/0001
     *
     * IMPORTANT: This is extracted verbatim from the original logic in
     * RegisteredUserController@store. The algorithm and format are
     * unchanged — only the location has moved, so both Public Registration 
     * and Admin Registration call this single source of truth instead of
     * duplicating the loop.
     */
    protected const RESERVED_PREFIXES = ['SGL', 'ADMIN', 'TEST', 'STAFF', 'STU'];

    public function generate(?int $schoolId): string
    {
        return DB::transaction(function () use ($schoolId) {
            $year = now()->year;
            $prefix = 'SGL';
            $school = null;

            if ($schoolId) {
                $school = School::where('id', $schoolId)->lockForUpdate()->first();
                if (! $school) {
                    throw new \RuntimeException('School not found.');
                }
                $prefix = $this->resolvePrefix($school);
            }

            return $this->nextStudentId($prefix, $year);
        });
    }



    /**
     * Generate the next unique Staff/Owner Registration ID.
     *
     * Format: Staff/{PREFIX}{YEAR}/{001} — e.g. Staff/EMMMBHS2026/001
     *
     * $schoolId is required. When null (platform-level staff such as Super
     * Admin), the fixed prefix 'SGL' is used and no school row is locked.
     */
    public function generateForStaff(?int $schoolId): string
    {
        return DB::transaction(function () use ($schoolId) {
            $year = now()->year;

            $school = School::where('id', $schoolId)->lockForUpdate()->first();
            if (! $school) {
                throw new \RuntimeException('School not found.');
            }

            $prefix = $this->resolvePrefix($school);

            return $this->nextStaffId($prefix, $year);
        });
    }

    /**
     * Resolve the ID prefix to use for a school.
     *
     * Existing school ($school given):
     *   - returns the saved id_prefix if set (locked);
     *   - otherwise (pre-existing schools with NULL id_prefix) derives a
     *     default, saves it on the school, and returns it.
     *
     * Not-yet-created school ($school = null):
     *   - a typed prefix wins (validated, must be unique);
     *   - otherwise derives from short_name / school_name with
     *     SGL / SGL2 / SGL3 … fallback, ensuring uniqueness.
     *
     * The caller must run this inside DB::transaction().
     */
    public function resolvePrefix(
        ?School $school,
        ?string $typedPrefix = null,
        ?string $schoolName = null,
        ?string $shortName = null
    ): string {
        if ($school) {
            if ($school->id_prefix) {
                return $school->id_prefix;
            }

            $prefix = $this->deriveDefaultPrefix(
                $schoolName ?? $school->school_name,
                $shortName ?? $school->short_name
            );

            $prefix = $this->ensureUniquePrefix($prefix, $school->id);

            $school->update(['id_prefix' => $prefix]);

            return $prefix;
        }

        if ($typedPrefix) {
            $prefix = strtoupper(trim($typedPrefix));
            $this->validateTypedPrefix($prefix);

            if ($this->prefixIsTaken($prefix, null)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'id_prefix' => 'This ID prefix is already taken.',
                ]);
            }

            return $prefix;
        }

        return $this->ensureUniquePrefix(
            $this->deriveDefaultPrefix($schoolName ?? '', $shortName ?? null),
            null
        );
    }

    protected function deriveDefaultPrefix(string $schoolName, ?string $shortName): string
    {
        $candidate = $this->normalisePrefix($shortName);
        if ($candidate) {
            return $candidate;
        }

        $candidate = $this->initialsFromName($schoolName);
        if ($candidate) {
            return $candidate;
        }

        return $this->nextFreeFallback('SGL');
    }

    protected function normalisePrefix(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        $value = strtoupper(trim($value));
        $value = preg_replace('/[^A-Z0-9]/', '', $value);

        if (! $value || strlen($value) < 2 || strlen($value) > 8) {
            return null;
        }

        if (in_array($value, self::RESERVED_PREFIXES)) {
            return null;
        }

        return $value;
    }

    protected function initialsFromName(string $name): ?string
    {
        $words = preg_split('/\s+/', trim((string) $name));
        $initials = '';

        foreach ($words as $word) {
            $first = substr($word, 0, 1);
            if (! preg_match('/[A-Z0-9]/i', $first)) {
                continue;
            }
            $initials .= strtoupper($first);
        }

        if (! $initials || strlen($initials) < 2) {
            return null;
        }

        $initials = substr($initials, 0, 8);

        if (in_array($initials, self::RESERVED_PREFIXES)) {
            return null;
        }

        return $initials;
    }

    protected function nextFreeFallback(string $base): string
    {
        $candidate = $base;
        $suffix = 2;

        while ($this->prefixIsTaken($candidate, null)) {
            $candidate = $base . $suffix++;
        }

        return $candidate;
    }

    /**
     * Ensure a candidate prefix is unique across schools.
     *
     * Agreed order: derived prefix taken → SGL → SGL2, SGL3…
     * (no digit-append on the derived prefix).
     */
    protected function ensureUniquePrefix(string $prefix, ?int $schoolId): string
    {
        if (! $this->prefixIsTaken($prefix, $schoolId)) {
            return $prefix;
        }

        return $this->nextFreeFallback('SGL');
    }

    protected function prefixIsTaken(string $prefix, ?int $schoolId): bool
    {
        $query = School::withTrashed()->where('id_prefix', $prefix);

        if ($schoolId) {
            $query->where('id', '!=', $schoolId);
        }

        return $query->exists();
    }

    protected function validateTypedPrefix(string $prefix): void
    {
        if (! preg_match('/^[A-Z0-9]{2,8}$/', $prefix)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'id_prefix' => 'ID prefix must be 2–8 uppercase alphanumeric characters.',
            ]);
        }

        if (in_array($prefix, self::RESERVED_PREFIXES)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'id_prefix' => 'This ID prefix is reserved and cannot be used.',
            ]);
        }
    }

    /**
     * Next student sequence for {PREFIX}{YEAR}/{0001}.
     */
    protected function nextStudentId(string $prefix, int $year): string
    {
        $pattern = "{$prefix}{$year}/%";
        $regex = '/^' . preg_quote("{$prefix}{$year}/", '/') . '(\d+)$/';

        $max = 0;
        foreach (User::where('registration_id', 'like', $pattern)->pluck('registration_id') as $id) {
            if (preg_match($regex, $id, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        $next = $max + 1;
        $id = "{$prefix}{$year}/" . str_pad($next, 4, '0', STR_PAD_LEFT);

        while (User::where('registration_id', $id)->exists()) {
            $next++;
            $id = "{$prefix}{$year}/" . str_pad($next, 4, '0', STR_PAD_LEFT);
        }

        return $id;
    }

    /**
     * Next staff sequence for Staff/{PREFIX}{YEAR}/{001}.
     */
    protected function nextStaffId(string $prefix, int $year): string
    {
        $pattern = "Staff/{$prefix}{$year}/%";
        $regex = '/^Staff\/' . preg_quote("{$prefix}{$year}/", '/') . '(\d+)$/';

        $max = 0;
        foreach (User::where('registration_id', 'like', $pattern)->pluck('registration_id') as $id) {
            if (preg_match($regex, $id, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        $next = $max + 1;
        $id = "Staff/{$prefix}{$year}/" . str_pad($next, 3, '0', STR_PAD_LEFT);

        while (User::where('registration_id', $id)->exists()) {
            $next++;
            $id = "Staff/{$prefix}{$year}/" . str_pad($next, 3, '0', STR_PAD_LEFT);
        }

        return $id;
    }

    /**
     * Generate the next unique School Registration ID.
     *
     * Format: SGL{year}/{001} — e.g. SGL2026/001
     *
     * Same algorithm/convention as generate() and generateForStaff(),
     * applied to the schools table instead of users. Phase 2 addition.
     * Counter stays global across all schools; only the format changes.
     */
    public function generateForSchool(): string
    {
        $year = now()->year;
        $prefix = "SGL{$year}";

        // withoutGlobalScopes() includes soft-deleted rows, which still
        // occupy the unique index on registration_id.
        $lastId = \App\Models\School::withoutGlobalScopes()
            ->where(function ($q) use ($prefix, $year) {
                $q->where('registration_id', 'like', "{$prefix}/%")
                  ->orWhere('registration_id', 'like', "SGL/{$year}/%");
            })
            ->orderByDesc('registration_id')
            ->value('registration_id');

        $nextNumber = 1;

        if ($lastId && preg_match('/(\d+)$/', $lastId, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        do {
            $padded = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            $registrationId = "SGL{$year}/{$padded}";
            $legacyId = "SGL/{$year}/{$padded}";
            $nextNumber++;
        } while (
            \App\Models\School::withoutGlobalScopes()
            ->where(function ($q) use ($registrationId, $legacyId) {
                $q->where('registration_id', $registrationId)
                  ->orWhere('registration_id', $legacyId);
            })
            ->exists()
        );

        return $registrationId;
    }

    /**
     * Generate the next unique Admission Number.
     *
     * Format: ADM{year}/{00001} — e.g. ADM2026/00001
     *
     * Per-school, per-year sequence. Matches both legacy 'ADM/{YEAR}/n'
     * and new 'ADM{YEAR}/n' formats. Existing numbers are never rewritten.
     */
    public function generateForAdmission(?int $schoolId): string
    {
        return DB::transaction(function () use ($schoolId) {
            $year = now()->year;

            if ($schoolId) {
                \App\Models\School::where('id', $schoolId)->lockForUpdate()->first();
            }

            $pattern1 = "ADM{$year}/%";
            $pattern2 = "ADM/{$year}/%";
            $regex = '/^ADM\/?' . preg_quote("{$year}/", '/') . '(\d+)$/';

            $query = \App\Models\Admission::where(function ($q) use ($pattern1, $pattern2) {
                $q->where('admission_number', 'like', $pattern1)
                  ->orWhere('admission_number', 'like', $pattern2);
            });
            if ($schoolId) {
                $query->where('school_id', $schoolId);
            }

            $max = 0;
            foreach ($query->pluck('admission_number') as $number) {
                if (preg_match($regex, $number, $matches)) {
                    $max = max($max, (int) $matches[1]);
                }
            }

            $next = $max + 1;
            $admissionNumber = "ADM{$year}/" . str_pad($next, 5, '0', STR_PAD_LEFT);

            $existsQuery = \App\Models\Admission::where('admission_number', $admissionNumber);
            if ($schoolId) {
                $existsQuery->where('school_id', $schoolId);
            }

            while ($existsQuery->exists()) {
                $next++;
                $admissionNumber = "ADM{$year}/" . str_pad($next, 5, '0', STR_PAD_LEFT);
                $existsQuery = \App\Models\Admission::where('admission_number', $admissionNumber);
                if ($schoolId) {
                    $existsQuery->where('school_id', $schoolId);
                }
            }

            return $admissionNumber;
        });
    }
}
