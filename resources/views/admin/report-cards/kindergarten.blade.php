<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Kindergarten-edmol</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 17px;
            margin: 20px;
        }

        /* HEADER */
        .school-header {
            text-align: center;
        }

        .school-header h2 {
            margin: 0;
            font-weight: bold;
            color: navy;
            /* 🔥 CHANGE COLOR HERE */
        }

        .school-header p {
            margin: 2px 0;
        }

        .school-header a {
            color: blue;
            text-decoration: underline;
        }

        h3.report-title {
            text-align: center;
            color: navy;
            font-weight: bold;
            margin: 10px 0;
        }

        .student-info {
            margin: 15px 0;
            font-weight: bold;
        }

        /* ================= TABLE (MAIN FIX) ================= */

        /* Default = compact (fixes spacing issue) */
        table {
            width: auto;
            /* 🔥 prevents stretching */
            margin: 0 auto;
            /* center table */
            border-collapse: collapse;
            table-layout: fixed;
        }

        /* Full width only for large tables */
        .full-width-table {
            width: 100%;
        }

        /* Borders */
        table,
        th,
        td {
            border: 2px solid black;
        }

        /* Cell spacing */
        th,
        td {
            padding: 6px 8px;
            text-align: center;
        }

        /* First column (Subject) */
        table tr th:first-child,
        table tr td:first-child {
            min-width: 120px;
            max-width: 110px;
            white-space: normal;
            word-wrap: break-word;
            text-align: left;
            padding-left: 10px;
        }

        /* Other columns (grades) */
        table tr th:not(:first-child),
        table tr td:not(:first-child) {
            min-width: 45px;
            white-space: nowrap;
            font-size: 17px;
        }

        /* Period view (few columns) */
        .period-view th:first-child,
        .period-view td:first-child {
            width: 70%;
        }

        .period-view th:last-child,
        .period-view td:last-child {
            width: 30%;
        }

        /* ================= COLORS ================= */

        .red-grade {
            color: rgb(236, 3, 3);
            font-weight: bold;
        }

        .blue-grade {
            color: #0267fd;
            font-weight: bold;
        }

        /* ================= BUTTON ================= */

        .print-button {
            margin-bottom: 20px;
            padding: 8px 16px;
            background-color: #002966;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .print-button:hover {
            background-color: #063dac;
        }

        /* ================= SIGNATURE ================= */

        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .signature div {
            text-align: center;
            width: 200px;
        }

        /* ================= PROFESSIONAL FOOTER CONTAINER ================= */
        .footer-info-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            max-width: 520px;
            margin: 45px auto 0 auto;
            gap: 20px;
        }

        /* Left Side: Grading Card Layout */
        .grading-method-box {
            flex: 1;
        }

        .grading-method-box .brand-title {
            font-size: 15px;
            color: navy;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 8px 0;
            border-bottom: 2px solid navy;
            padding-bottom: 3px;
        }

        .grade-scale-row {
            display: flex;
            justify-content: space-between;
            padding: 3px 0;
            font-size: 14px;
            border-bottom: 1px dashed #e5e7eb;
        }

        .grade-range {
            font-weight: bold;
            color: #333;
        }

        .grade-label {
            font-style: italic;
            font-weight: 500;
        }

        /* Right Side: QR Code Frame */
        .qr-code-box {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .qr-frame {
            width: 90px;
            height: 90px;
            border: 2px solid navy;
            /* Branded frame color */
            padding: 4px;
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .qr-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .qr-caption {
            font-size: 11px;
            font-style: italic;
            color: navy;
            margin: 4px 0 0 0;
            font-weight: bold;
        }

        /* ================= PRINT CONFIGURATION ================= */

        @media print {

            body {
                margin: 0;
                font-size: 17px !important;
                /* Global scale down to ensure components don't roll onto page 2 */
                color: #000;
                -webkit-print-color-adjust: exact;
            }

            /* 🔥 Prevent auto shrink */
            html,
            body {
                zoom: 1;
            }

            .print-button {
                display: none;
            }

            /* 🔥 CRITICAL FIX FOR PRINT */
            table {
                width: auto !important;
                /* prevents stretching */
                margin: 4px auto !important;
                font-size: 20px !important;
            }

            /* 🔥 TARGET ONLY THE HEADER CELLS FOR SHRINKING */
            table thead tr th {
                font-size: 14px !important;
                /* Makes header text smaller */
                padding: 2px 4px !important;
                /* Tighter padding on the header row */
                line-height: 1.1 !important;
                /* Prevents tall header row spacing */
            }

            /* Keeps the Subject header left-aligned but allows it to stay smaller */
            table thead tr th:first-child {
                text-align: left;
            }

            th,
            td {
                padding: 3px 5px !important;
                /* Tighten up row spaces to fit elements on shorter paper */
                text-align: center;
                white-space: nowrap;
                font-size: 18px !important;
            }

            /* Allow subject wrapping without stretching excessively */
            th:first-child,
            td:first-child {
                white-space: normal;
                width: auto !important;
                /* 🔥 Lets the column fit the text size naturally */
                max-width: 140px !important;
                /* Prevents it from getting too wide */
                min-width: 90px !important;
                /* Ensures it doesn't get squeezed too tiny */
                text-align: left;
            }

            /* Prevent row breaking */
            tr {
                page-break-inside: avoid;
            }

            .school-header {
                margin-bottom: 2px !important;
                min-height: 65px !important;
                /* Shrunk from 80px to prevent header from eating vertical room */
            }

            .school-header h2 {
                font-size: 13px !important;
            }

            .school-header p {
                font-size: 11px !important;
                margin: 1px 0 !important;
            }

            .header-left,
            .header-right {
                top: 50%;
                transform: translateY(-50%);
            }

            .school-logo {
                width: 60px !important;
                /* Clean size reduction to ensure 1-page limits */
                height: 60px !important;
                object-fit: cover;
                object-position: center;
                border-radius: 45%;
                display: block;
                border: 2px solid #0e0e14;
                overflow: hidden;
                /* 🔥 prevents cut-off */
            }

            .report-title-box {
                border: 3px solid #990000 !important;
                padding: 3px !important;
                font-size: 12px !important;
                width: 60% !important;
                margin: 5px auto !important;
            }

            .student-info {
                margin: 4px 0 !important;
                font-size: 12px !important;
            }

            .signature {
                margin-top: 15px !important;
                /* Pull elements upwards snugly */
            }

            .signature div {
                page-break-inside: avoid;
                font-size: 12px !important;
                width: 150px !important;
            }

            /* Target the grading section wrapper directly to enforce single page bounds */
            .grading-method-box {
                margin-top: 10px !important;
                page-break-inside: avoid;
            }

            .grading-method-box h1 {
                font-size: 13px !important;
                margin: 2px 0 !important;
            }

            .grading-method-box h2 {
                font-size: 11px !important;
                margin: 1px 0 !important;
            }

            .footer-note {
                font-size: 11px !important;
                margin-top: 8px !important;
                padding-top: 4px !important;
                max-width: 400px !important;
            }

            /* Enforce tight single page margins inside your @media print query */
            .footer-info-container {
                margin-top: 25px !important;
                max-width: 440px !important;
                gap: 15px !important;
                page-break-inside: avoid;
            }

            .grading-method-box .brand-title {
                font-size: 12px !important;
                margin-bottom: 4px !important;
            }

            .grade-scale-row {
                font-size: 11px !important;
                padding: 1px 0 !important;
            }

            .qr-code-box {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
            }

            .qr-frame {
                width: 70px !important;
                height: 70px !important;

                display: flex;
                align-items: center;
                justify-content: center;

                border: 1.5px solid navy;
                padding: 2px;
            }

            .qr-frame svg {
                display: block;
                width: 100%;
                height: 100%;
            }

            .qr-caption {
                display: block;
                margin-top: 4px !important;
                font-size: 10px !important;
                font-weight: bold;
                color: #000 !important;
                line-height: 1.2;
            }

        }

        /* ================= NO-PRINTING SCREEN ENGINE BASE STYLES ================= */

        /* HEADER LAYOUT for logo and image*/
        .school-header {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            margin-bottom: 10px;
            min-height: 110px;
            /* 🔥 IMPORTANT: controls space for images */
        }

        /* LEFT LOGO */
        .header-left {
            position: absolute;
            left: 0;
            top: 50%;
            /* 🔥 vertical center */
            transform: translateY(-50%);
        }

        /* RIGHT IMAGE (STUDENT PHOTO) */
        .header-right {
            position: absolute;
            right: 0;
            top: 50%;
            /* 🔥 vertical center */
            transform: translateY(-50%);
        }

        /* CENTER TEXT */
        .header-center {
            text-align: center;
            width: 100%;
        }

        /* LOGO + STUDENT IMAGE STYLE */
        .school-logo {
            width: 80px;
            height: 80px;
            object-fit: cover;
            object-position: center;
            /* 🔥 FIX 1: centers image properly */
            border-radius: 45%;
            border: 2px solid #0e0e14;
            display: block;
            /* 🔥 FIX 2: prevents inline distortion */
        }

        /* REPORT TITLE BOX */
        .report-title-box {
            text-align: center;
            border: 5px solid #990000;
            /* 🔥 CHANGE COLOR HERE */
            padding: 6px;
            font-weight: bold;
            font-size: 15px;
            width: 70%;
            margin: 10px auto;
        }

        /* MOBILE RESPONSIVENESS */
        @media (max-width: 768px) {
            .school-logo {
                width: 50px;
                height: 50px;
            }

            .report-title-box {
                width: 90%;
                font-size: 14px;
            }
        }

        /* FOOTER LEGAL NOTE */
        .footer-note {
            text-align: center;
            font-size: 16px;
            margin-top: 15px;
            font-style: italic;
            color: #242323;
            border-top: 1px solid #999;
            padding-top: 6px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .grade-A {
            color: #2563eb;
            /* blue */
            font-weight: 600;
        }

        .grade-B {
            color: #2563eb;
            /* blue */
            font-weight: 600;
        }

        .grade-C {
            color: #2563eb;
            /* blue */
            font-weight: 600;
        }

        .grade-F {
            color: #dc2626;
            /* red */
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="report-card">

        <!-- Print button -->
        <button class="print-button" onclick="window.print()">🖨 Print Report Card</button>

        <!-- School header -->
        @php
            $student = $enrollment->student;
            if (!isset($grades)) {
                $grades = \App\Models\StudentGrade::where('school_id', $enrollment->school_id)
                    ->where('enrollment_id', $enrollment->id)
                    ->get();
                //default academy year if not provided
                $period = $period ?? 'yearly';
            }
        @endphp

        @if (request()->query('showHeader', 1))
            {{-- default to 1 if missing --}}
            <div class="school-header">

                <!-- LEFT: SCHOOL LOGO -->
                <div class="header-left">
                    <img src="{{ $branding['logo'] ? asset('storage/' . $branding['logo']) : asset('kiddos-school-master/images/School_logo_reciept.jpeg') }}"
                        alt="School Logo" class="school-logo">
                </div>

                <!-- CENTER: SCHOOL TEXT -->
                <div class="header-center">
                    <h2>{{ strtoupper($branding['name']) }}</h2>
                    <p>{{ $branding['address'] }}</p>
                    @if ($branding['po_box'])
                        <p>{{ $branding['po_box'] }}</p>
                    @endif
                    <p>
                        @if ($branding['email'])
                            <a href="mailto:{{ $branding['email'] }}">{{ $branding['email'] }}</a>
                        @endif
                        @if ($branding['email'] && $branding['phone'])
                            -
                        @endif
                        {{ $branding['phone'] }}
                    </p>
                    @if ($branding['website'] || $branding['school_number'])
                        <p>
                            {{ $branding['website'] }}
                            @if ($branding['website'] && $branding['school_number'])
                                -
                            @endif
                            {{ $branding['school_number'] }}
                        </p>
                    @endif
                </div>
               <!-- RIGHT: STUDENT IMAGE -->
<div class="header-right">
    <img src="{{ $student->image
        ? asset('storage/' . $student->image)
        : asset('logo/default-avatar.png') }}"
        alt="Student Photo" class="school-logo"
        onerror="this.onerror=null;this.src='{{ asset('logo/default-avatar.png') }}';">
</div>
            </div>

            <!-- REPORT TITLE -->
            <div class="report-title-box">
                KINDERGARTEN GRADE SHEET
            </div>
        @endif

        <!-- Student information -->
        <div class="student-info">
            <span>STUDENT'S NAME: {{ $student->name }}</span>
            <span style="float: right;">GRADE:
                {{ $enrollment->grade->level }}{{ $enrollment->grade->section ? ' - ' . $enrollment->grade->section : '' }}</span>
        </div>

        <div class="student-info">
            <span style="float: right;">ID: {{ $student->user->registration_id }}</span>
            <span>ACADEMIC YEAR: {{ $enrollment->academicYear->name ?? 'N/A' }}</span>

        </div>
        <!-- function to convert grade into letter  -->
        @php
            function gradeLetter($score)
            {
                if ($score === null || $score === '') {
                    return 'NG';
                }

                if ($score >= 90) {
                    return 'A';
                }
                if ($score >= 80) {
                    return 'B';
                }
                if ($score >= 70) {
                    return 'C';
                }
                if ($score >= 65) {
                    return 'F';
                }

                return 'F';
            }
        @endphp

        <!-- Report card table -->
        <table class="{{ in_array($period, ['p1', 'p2', 'p3', 'p4', 'p5', 'p6']) ? 'period-view' : '' }}">
            <thead>
                <tr>
                    <th>Subject</th>
                    <!-- Display columns dynamically based on selected period -->
                    @if (in_array($period, ['p1', 'semester1', 'yearly']))
                        <th>1st Pd</th>
                    @endif
                    @if (in_array($period, ['p2', 'semester1', 'yearly']))
                        <th>2nd Pd</th>
                    @endif
                    @if (in_array($period, ['p3', 'semester1', 'yearly']))
                        <th>3rd Pd</th>
                    @endif
                    @if (in_array($period, ['semester1', 'yearly']))
                        <th>1st Exam</th>
                        <th>1st Sem.Avg</th>
                    @endif
                    @if (in_array($period, ['p4', 'semester2', 'yearly']))
                        <th>4th Pd</th>
                    @endif
                    @if (in_array($period, ['p5', 'semester2', 'yearly']))
                        <th>5th Pd</th>
                    @endif
                    @if (in_array($period, ['p6', 'semester2', 'yearly']))
                        <th>6th Pd</th>
                    @endif
                    @if (in_array($period, ['semester2', 'yearly']))
                        <th>2nd Exam</th>
                        <th>2nd Sem.Avg</th>
                    @endif
                    @if ($period === 'yearly')
                        <th>Yearly Avg</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @php
                    // Grade color logic: red if score

                    function gradeColor($score)
                    {
                        if ($score === null || $score === '') {
                            return 'NG';
                        }

                        if ($score >= 90) {
                            return 'grade-A';
                        }
                        if ($score >= 80) {
                            return 'grade-B';
                        }
                        if ($score >= 70) {
                            return 'grade-C';
                        }

                        return 'grade-F';
                    }

                    $isIncomplete = function ($v) {
                        return $v !== null && $v !== '' && is_numeric($v) && (float) $v == 0;
                    };

                @endphp

                @foreach ($grades as $grade)
                    @php
                        // Calculate semester and yearly averages
                        $periodAvg1 = ($grade->period1 + $grade->period2 + $grade->period3) / 3;
                        $firstSemAvg = round(($periodAvg1 + $grade->exam1) / 2);

                        $periodAvg2 = ($grade->period4 + $grade->period5 + $grade->period6) / 3;
                        $secondSemAvg = round(($periodAvg2 + $grade->exam2) / 2);

                        $yearAvg = round(($firstSemAvg + $secondSemAvg) / 2, 2);

                        // Incomplete flags from raw cells only
                        $sem1Inc = $isIncomplete($grade->period1) || $isIncomplete($grade->period2) || $isIncomplete($grade->period3) || $isIncomplete($grade->exam1);
                        $sem2Inc = $isIncomplete($grade->period4) || $isIncomplete($grade->period5) || $isIncomplete($grade->period6) || $isIncomplete($grade->exam2);
                        $yearlyInc = $sem1Inc || $sem2Inc;


                    @endphp

                    <tr>
                        <td>{{ $grade->subject->name }}</td>

                        <!-- Dynamic period columns -->
                        @if (in_array($period, ['p1', 'semester1', 'yearly']))
                            <td> <span class="{{ gradeColor($grade->period1) }}">
                                    {{ $grade->period1 === null || $grade->period1 === '' ? gradeLetter($grade->period1) : (is_numeric($grade->period1) && (float) $grade->period1 == 0 ? 'I' : gradeLetter($grade->period1)) }}</span></td>
                        @endif
                        @if (in_array($period, ['p2', 'semester1', 'yearly']))
                            <td> <span class="{{ gradeColor($grade->period2) }}">
                                    {{ $grade->period2 === null || $grade->period2 === '' ? gradeLetter($grade->period2) : (is_numeric($grade->period2) && (float) $grade->period2 == 0 ? 'I' : gradeLetter($grade->period2)) }}</span></td>
                        @endif
                        @if (in_array($period, ['p3', 'semester1', 'yearly']))
                            <td> <span class="{{ gradeColor($grade->period3) }}">
                                    {{ $grade->period3 === null || $grade->period3 === '' ? gradeLetter($grade->period3) : (is_numeric($grade->period3) && (float) $grade->period3 == 0 ? 'I' : gradeLetter($grade->period3)) }}</span></td>
                        @endif
                        @if (in_array($period, ['semester1', 'yearly']))
                            <td> <span
                                    class="{{ gradeColor($grade->exam1) }}"><strong>{{ $grade->exam1 === null || $grade->exam1 === '' ? gradeLetter($grade->exam1) : (is_numeric($grade->exam1) && (float) $grade->exam1 == 0 ? 'I' : gradeLetter($grade->exam1)) }}</strong></span>
                            </td>
                            <td><span
                                    class="{{ $sem1Inc ? 'grade-F' : gradeColor($firstSemAvg) }}"><strong>{{ $sem1Inc ? 'I' : gradeLetter($firstSemAvg) }}</strong></span>
                            </td>
                        @endif
                        @if (in_array($period, ['p4', 'semester2', 'yearly']))
                            <td> <span class="{{ gradeColor($grade->period4) }}">
                                    {{ $grade->period4 === null || $grade->period4 === '' ? gradeLetter($grade->period4) : (is_numeric($grade->period4) && (float) $grade->period4 == 0 ? 'I' : gradeLetter($grade->period4)) }}</span></td>
                        @endif
                        @if (in_array($period, ['p5', 'semester2', 'yearly']))
                            <td> <span class="{{ gradeColor($grade->period5) }}">
                                    {{ $grade->period5 === null || $grade->period5 === '' ? gradeLetter($grade->period5) : (is_numeric($grade->period5) && (float) $grade->period5 == 0 ? 'I' : gradeLetter($grade->period5)) }}</span></td>
                        @endif
                        @if (in_array($period, ['p6', 'semester2', 'yearly']))
                            <td> <span class="{{ gradeColor($grade->period6) }}">
                                    {{ $grade->period6 === null || $grade->period6 === '' ? gradeLetter($grade->period6) : (is_numeric($grade->period6) && (float) $grade->period6 == 0 ? 'I' : gradeLetter($grade->period6)) }}</span></td>
                        @endif
                        @if (in_array($period, ['semester2', 'yearly']))
                            <td> <span
                                    class="{{ gradeColor($grade->exam2) }}"><strong>{{ $grade->exam2 === null || $grade->exam2 === '' ? gradeLetter($grade->exam2) : (is_numeric($grade->exam2) && (float) $grade->exam2 == 0 ? 'I' : gradeLetter($grade->exam2)) }}</strong></span>
                            </td>
                            <td><span
                                    class="{{ $sem2Inc ? 'grade-F' : gradeColor($secondSemAvg) }}"><strong>{{ $sem2Inc ? 'I' : gradeLetter($secondSemAvg) }}</strong></span>
                            </td>
                        @endif
                        @if ($period === 'yearly')
                            <td><span
                                    class="{{ $yearlyInc ? 'grade-F' : gradeColor($yearAvg) }}"><strong>{{ $yearlyInc ? 'I' : gradeLetter($yearAvg) }}</strong></span>
                            </td>
                        @endif
                    </tr>
                @endforeach

                @php
                    // 1. Calculate the values you want to show
                    // 2. Calculate how many columns are actually displayed in the current view
                    $totalCols = 1; // The "Subject" column

                    if (in_array($period, ['p1', 'p2', 'p3', 'p4', 'p5', 'p6'])) {
                        $totalCols += 1;
                    } elseif (in_array($period, ['semester1', 'semester2'])) {
                        $totalCols += 5; // 3 periods + 1 exam + 1 average
                    } elseif ($period === 'yearly') {
                        $totalCols += 11; // All columns
                    }
                @endphp
                @php
                    $colHasI = [];
                    foreach ($grades as $gradeRow) {
                        $colHasI['p1'] = ($colHasI['p1'] ?? false) || $isIncomplete($gradeRow->period1);
                        $colHasI['p2'] = ($colHasI['p2'] ?? false) || $isIncomplete($gradeRow->period2);
                        $colHasI['p3'] = ($colHasI['p3'] ?? false) || $isIncomplete($gradeRow->period3);
                        $colHasI['exam1'] = ($colHasI['exam1'] ?? false) || $isIncomplete($gradeRow->exam1);
                        $colHasI['semester1'] = ($colHasI['semester1'] ?? false) || ($isIncomplete($gradeRow->period1) || $isIncomplete($gradeRow->period2) || $isIncomplete($gradeRow->period3) || $isIncomplete($gradeRow->exam1));
                        $colHasI['p4'] = ($colHasI['p4'] ?? false) || $isIncomplete($gradeRow->period4);
                        $colHasI['p5'] = ($colHasI['p5'] ?? false) || $isIncomplete($gradeRow->period5);
                        $colHasI['p6'] = ($colHasI['p6'] ?? false) || $isIncomplete($gradeRow->period6);
                        $colHasI['exam2'] = ($colHasI['exam2'] ?? false) || $isIncomplete($gradeRow->exam2);
                        $colHasI['semester2'] = ($colHasI['semester2'] ?? false) || ($isIncomplete($gradeRow->period4) || $isIncomplete($gradeRow->period5) || $isIncomplete($gradeRow->period6) || $isIncomplete($gradeRow->exam2));
                    }
                    $colHasI['yearly'] = ($colHasI['semester1'] ?? false) || ($colHasI['semester2'] ?? false);
                @endphp
                <tr style="background:#f3f4f6; font-weight: bold;">
                    <td>Average</td>

                    @if (in_array($period, ['p1', 'semester1', 'yearly']))
                        @php $avgVal = $periodAverages['p1'][$enrollment->id] ?? null; @endphp
                        <td><span class="{{ (($colHasI['p1'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['p1'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                    @endif

                    @if (in_array($period, ['p2', 'semester1', 'yearly']))
                        @php $avgVal = $periodAverages['p2'][$enrollment->id] ?? null; @endphp
                        <td><span class="{{ (($colHasI['p2'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['p2'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                    @endif

                    @if (in_array($period, ['p3', 'semester1', 'yearly']))
                        @php $avgVal = $periodAverages['p3'][$enrollment->id] ?? null; @endphp
                        <td><span class="{{ (($colHasI['p3'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['p3'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                    @endif

                    @if (in_array($period, ['semester1', 'yearly']))
                        @php $avgVal = $periodAverages['exam1'][$enrollment->id] ?? null; @endphp
                        <td><span
                                class="{{ (($colHasI['exam1'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['exam1'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                        @php $avgVal = $periodAverages['semester1'][$enrollment->id] ?? null; @endphp
                        <td><span
                                class="{{ (($colHasI['semester1'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['semester1'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                    @endif

                    @if (in_array($period, ['p4', 'semester2', 'yearly']))
                        @php $avgVal = $periodAverages['p4'][$enrollment->id] ?? null; @endphp
                        <td><span class="{{ (($colHasI['p4'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['p4'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                    @endif

                    @if (in_array($period, ['p5', 'semester2', 'yearly']))
                        @php $avgVal = $periodAverages['p5'][$enrollment->id] ?? null; @endphp
                        <td><span class="{{ (($colHasI['p5'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['p5'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                    @endif

                    @if (in_array($period, ['p6', 'semester2', 'yearly']))
                        @php $avgVal = $periodAverages['p6'][$enrollment->id] ?? null; @endphp
                        <td><span class="{{ (($colHasI['p6'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['p6'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                    @endif

                    @if (in_array($period, ['semester2', 'yearly']))
                        @php $avgVal = $periodAverages['exam2'][$enrollment->id] ?? null; @endphp
                        <td><span
                                class="{{ (($colHasI['exam2'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['exam2'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                        @php $avgVal = $periodAverages['semester2'][$enrollment->id] ?? null; @endphp
                        <td><span
                                class="{{ (($colHasI['semester2'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['semester2'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                    @endif

                    @if ($period === 'yearly')
                        @php $avgVal = $periodAverages['yearly'][$enrollment->id] ?? null; @endphp
                        <td><span
                                class="{{ (($colHasI['yearly'] ?? false) ? 'grade-F' : ($avgVal === null ? 'grade-F' : gradeColor($avgVal))) }}"><strong>{{ (($colHasI['yearly'] ?? false) ? 'I' : ($avgVal === null ? 'I' : gradeLetter($avgVal))) }}</strong></span>
                        </td>
                    @endif
                </tr>

                <tr style="background:#f3f4f6; font-weight: bold;">
                    <td>Rank</td>

                    @if (in_array($period, ['p1', 'semester1', 'yearly']))
                        <td>{{ $periodRanks['p1'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>
                    @endif

                    @if (in_array($period, ['p2', 'semester1', 'yearly']))
                        <td>{{ $periodRanks['p2'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>
                    @endif

                    @if (in_array($period, ['p3', 'semester1', 'yearly']))
                        <td>{{ $periodRanks['p3'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>
                    @endif

                    @if (in_array($period, ['semester1', 'yearly']))
                        {{-- ✅ FIXED: exam1 rank --}}
                        <td>{{ $periodRanks['exam1'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>

                        <td>{{ $periodRanks['semester1'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>
                    @endif

                    @if (in_array($period, ['p4', 'semester2', 'yearly']))
                        <td>{{ $periodRanks['p4'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>
                    @endif

                    @if (in_array($period, ['p5', 'semester2', 'yearly']))
                        <td>{{ $periodRanks['p5'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>
                    @endif

                    @if (in_array($period, ['p6', 'semester2', 'yearly']))
                        <td>{{ $periodRanks['p6'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>
                    @endif

                    @if (in_array($period, ['semester2', 'yearly']))
                        {{-- ✅ FIXED: exam2 rank --}}
                        <td>{{ $periodRanks['exam2'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>

                        <td>{{ $periodRanks['semester2'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>
                    @endif

                    @if ($period === 'yearly')
                        <td>{{ $periodRanks['yearly'][$enrollment->id] ?? '-' }} / {{ $totalStudents }}</td>
                    @endif
                </tr>

                <tr style="background:#f3f4f6; font-weight: bold;">
                    <td>Conduct</td>
                    @for ($i = 0; $i < $totalCols - 2; $i++)
                        <td></td>
                    @endfor
                    <td style="text-align: center;">{{ $conduct ?? '-' }}</td>
                </tr>

                {{-- Repeat same logic for Rank and Conduct --}}

            </tbody>
        </table>

        <!-- Signature / Footer -->
        @if (request()->query('showFooter', 1))
            <div class="signature">
                <div>
                    Signed: ______________________<br>
                    Class Sponsor
                </div>

                <div>
                    Approved: ______________________<br>
                    Principal
                </div>
            </div>
            <div class="footer-note">
                {{ $branding['footer']['note'] }}
            </div>
        @endif

        <div class="footer-info-container">

            <div class="grading-method-box">
                <h1 class="brand-title">Grading Method</h1>
                <div class="grade-scale-row">
                    <span class="grade-range">90 - 100%:</span>
                    <span class="grade-label label-excellent">A</span>
                </div>
                <div class="grade-scale-row">
                    <span class="grade-range">80 - 89%:</span>
                    <span class="grade-label label-vgood">B</span>
                </div>
                <div class="grade-scale-row">
                    <span class="grade-range">70 - 79%:</span>
                    <span class="grade-label label-good">C</span>
                </div>
                <div class="grade-scale-row">
                    <span class="grade-range">0 - 69%:</span>
                    <span class="grade-label label-fail">F</span>
                </div>
            </div>

            <div class="qr-code-box">
                <div class="qr-frame">
                    {!! QrCode::size(90)->backgroundColor(255, 255, 255)->color(0, 0, 128)->generate(route('public.verify.report_card', ['id' => $student->user->registration_id])) !!}
                </div>

                <div class="qr-caption">
                    Scan to Verify
                </div>
            </div>

        </div>
</body>

</html>
