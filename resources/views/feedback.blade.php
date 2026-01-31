<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ARTA CSM Form</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-linear-to-b from-sky-50 via-indigo-50 to-sky-100 p-6">

    <div class="max-w-5xl mx-auto bg-white shadow-2xl rounded-2xl p-8 space-y-8">

        {{-- HEADER --}}
        <div class="text-center space-y-2 border-b border-gray-300 pb-4">
            <p class="font-extrabold text-3xl text-gray-800">CLIENT SATISFACTION MEASUREMENT FORM</p>
            <p class="font-semibold text-gray-700">Help us serve you better!</p>
        </div>

        <form method="POST" action="{{ route('feedback.store') }}" class="space-y-8">
            @csrf

            {{-- hidden system fields --}}
            <input type="hidden" name="ticket_code" value="{{ Str::upper(Str::random(10)) }}">
            <input type="hidden" name="client_timestamp" value="{{ now() }}">

            {{-- CLIENT INFO --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">

                {{-- Row 1 --}}
                <div class="md:col-span-2">
                    <label class="block font-medium mb-1">Name (Optional)</label>
                    <input type="text" name="client_name" class="border border-black rounded-md p-2 w-full">
                </div>

                <div>
                    <label class="block font-medium mb-1">Date</label>
                    <input type="date" name="client_date" class="border border-black rounded-md p-2 w-full" required>
                </div>

                <div>
                    <label class="block font-medium mb-1">Sex</label>
                    <select name="client_sex" class="border border-black rounded-md p-2 w-full" required>
                        <option value="" disabled selected hidden>Select</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>
                </div>

                {{-- Row 2 --}}
                <div>
                    <label class="block font-medium mb-1">Age</label>
                    <input type="number" name="client_age" class="border border-black rounded-md p-2 w-full" min="0" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-medium mb-1">Region of Residence</label>
                    <input type="text" name="client_region" class="border border-black rounded-md p-2 w-full" required>
                </div>

                <div>
                    <label class="block font-medium mb-1">Service Availed</label>
                    <input type="text" name="service_availed" class="border border-black rounded-md p-2 w-full" required>
                </div>

            </div>



            {{-- DYNAMIC QUESTIONS --}}
            @foreach($questions->groupBy('group') as $group => $items)
            <div class="border border-gray-300 rounded-2xl p-6 bg-linear-to-br from-sky-50 via-indigo-50 to-sky-100 shadow-sm space-y-6">

                {{-- SECTION HEADER --}}
                <h3 class="font-bold text-lg mb-4 border-b border-gray-300 pb-2">
                    {{ $group === 'SQD' ? 'Service Quality Dimensions (SQD)' : 'Citizen’s Charter (CC)' }}
                </h3>

                {{-- CC Questions --}}
                @if($group === 'CC')
                <div class="overflow-x-auto w-full text-sm"> {{-- add w-full to ensure full width --}}
                    @foreach($items as $q)
                    @php
                    $options = is_string($q->options) ? json_decode($q->options, true) : $q->options;
                    @endphp

                    <div class="mb-6">
                        <p class="font-medium mb-2">{{ strtoupper($q->code) }}. {{ $q->label }}</p>

                        <div class="overflow-x-auto"> {{-- this wrapper ensures horizontal scroll --}}
                            <table class="min-w-max border border-gray-300 text-center"> {{-- min-w-max prevents shrinking too much --}}
                                <thead class="bg-indigo-100">
                                    <tr>
                                        @foreach($options as $v)
                                        <th class="border border-gray-300 p-2">{{ $v }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="bg-white hover:bg-gray-50">
                                        @foreach($options as $k => $v)
                                        <td class="border border-gray-300 p-2">
                                            <input type="radio" name="answers[{{ $q->code }}]" value="{{ $k }}" required>
                                        </td>
                                        @endforeach
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                    @endforeach
                </div>
                @endif


                {{-- SQD Questions in Table --}}
                @if($group === 'SQD')
                @php
                $sqdOptions = is_string($items->first()->options)
                ? json_decode($items->first()->options, true)
                : $items->first()->options;
                @endphp

                <div class="overflow-x-auto w-full"> {{-- scrollable container --}}
                    <table class="min-w-max border border-gray-300 text-sm text-center">
                        <thead class="bg-indigo-100">
                            <tr>
                                <th class="border border-gray-300 p-2 text-left">Questions</th>
                                @foreach($sqdOptions as $opt)
                                <th class="border border-gray-300 p-2">{{ $opt }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $q)
                            <tr class="bg-white hover:bg-indigo-50">
                                <td class="border border-gray-300 p-2 text-left">{{ strtoupper($q->code) }}. {{ $q->label }}</td>
                                @foreach($sqdOptions as $k => $v)
                                <td class="border border-gray-300 p-2">
                                    <input type="radio" name="answers[{{ $q->code }}]" value="{{ $k }}" required>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif


            </div>
            @endforeach

            {{-- COMMENTS --}}
            <div class="mt-8 border-t border-gray-300 pt-6">
                <label class="font-medium block mb-2">Comments / Suggestions</label>
                <textarea name="comment" rows="4" class="border border-black rounded-md p-2 w-full"></textarea>
            </div>

            {{-- ScanServe Feedback Toggle --}}
            <div class="mt-4">

                <button type="button" onclick="document.getElementById('scanserve-box').classList.toggle('hidden')" class="text-sm text-indigo-400 hover:text-indigo-200">
                    Want to give feedback about ScanServe?
                </button>

                <div id="scanserve-box" class="hidden mt-4">
                    <label class="font-medium block mb-2">
                        How can we improve ScanServe?
                    </label>

                    <textarea name="system_comment" rows="4" class="border border-black rounded-md p-2 w-full bg-indigo-50"></textarea>

                    <p class="text-xs text-gray-500 mt-1">
                        This feedback goes to the ScanServe system, not the office. Thank you!
                    </p>
                </div>

            </div>


            {{-- OVERALL SATISFACTION --}}
            <div class="mt-4">
                <label class="font-medium block mb-2">Overall Satisfaction</label>
                <select name="rating" class="border border-black rounded-md p-2 w-full" required>
                    <option value="" disabled selected hidden>Select your rating</option>
                    <option value="1">Very Dissatisfied</option>
                    <option value="2">Dissatisfied</option>
                    <option value="3">Neutral</option>
                    <option value="4">Satisfied</option>
                    <option value="5">Very Satisfied</option>
                </select>
            </div>

            <button class="w-full bg-indigo-600 text-white py-3 rounded-xl mt-6 hover:bg-indigo-700 transition">
                Submit Feedback
            </button>

            <div class="text-center text-xs text-gray-500 mt-4">
                &copy; ScanServe {{ date('Y') }}. All rights reserved.
        </form>
    </div>

    @if(session('success'))
    <div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 text-center animate-fade-in">

            <div class="mx-auto w-16 h-16 flex items-center justify-center rounded-full bg-green-100 mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h2 class="text-xl font-bold text-gray-800 mb-2">
                Feedback Submitted!
            </h2>

            <p class="text-gray-600 mb-6">
                {{ session('success') }}
            </p>

            <button onclick="closeSuccessModal()" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                OK
            </button>

        </div>
    </div>

    <script>
        function closeSuccessModal() {
            document.getElementById('successModal').classList.add('hidden');
        }

    </script>
    @endif
    
</body>
</html>

