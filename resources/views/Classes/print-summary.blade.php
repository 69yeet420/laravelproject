<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Attendance Summary — {{ $class->name }}</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-white text-primary font-sans p-8">

    <button onclick="window.print()"
        class="mb-6 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary/85 transition-colors print:hidden">
        Print
    </button>

    {{-- Report Header --}}
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-primary">Attendance Summary Report</h2>
        <p class="mt-1 text-base font-semibold text-accent">
            {{ $class->name }} — {{ $class->section }}
        </p>
        <p class="mt-1 text-sm text-primary/60">
            From {{ \Carbon\Carbon::parse($fromDate)->format('F d, Y') }}
            to {{ \Carbon\Carbon::parse($toDate)->format('F d, Y') }}
        </p>
    </div>

    {{-- Summary Table --}}
    <table class="w-full border-collapse text-sm">
        <thead>
            <tr class="bg-primary text-white">
                <th class="px-4 py-3 text-center font-semibold border border-primary/80 w-12">No.</th>
                <th class="px-4 py-3 text-left font-semibold border border-primary/80">Student Name</th>
                <th class="px-4 py-3 text-center font-semibold border border-primary/80 w-24">Present</th>
                <th class="px-4 py-3 text-center font-semibold border border-primary/80 w-24">Late</th>
                <th class="px-4 py-3 text-center font-semibold border border-primary/80 w-24">Absent</th>
                <th class="px-4 py-3 text-center font-semibold border border-primary/80 w-24">Excused</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                @php
                    $studentRecords = $records[$student->id] ?? collect();
                @endphp
                <tr class="{{ $loop->even ? 'bg-secondary/20' : 'bg-white' }}">
                    <td class="px-4 py-3 text-center border border-secondary/40 text-primary/60">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-3 text-left border border-secondary/40 font-medium text-primary">
                        {{ $student->name }}
                    </td>
                    <td class="px-4 py-3 text-center border border-secondary/40 font-semibold text-green-700">
                        {{ $studentRecords->where('status', 'P')->count() }}
                    </td>
                    <td class="px-4 py-3 text-center border border-secondary/40 font-semibold text-yellow-700">
                        {{ $studentRecords->where('status', 'L')->count() }}
                    </td>
                    <td class="px-4 py-3 text-center border border-secondary/40 font-semibold text-red-700">
                        {{ $studentRecords->where('status', 'A')->count() }}
                    </td>
                    <td class="px-4 py-3 text-center border border-secondary/40 font-semibold text-accent">
                        {{ $studentRecords->where('status', 'E')->count() }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Legend --}}
    <div class="mt-6 flex flex-wrap gap-4 text-xs font-semibold text-primary/60 print:mt-4">
        <span class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-sm bg-green-200 inline-block"></span> P = Present
        </span>
        <span class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-sm bg-yellow-200 inline-block"></span> L = Late
        </span>
        <span class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-sm bg-red-200 inline-block"></span> A = Absent
        </span>
        <span class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-sm bg-accent/30 inline-block"></span> E = Excused
        </span>
    </div>

</body>

</html>
