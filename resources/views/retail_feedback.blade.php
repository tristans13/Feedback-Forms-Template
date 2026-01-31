<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Retail CSM Form</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-yellow-50 p-6">

    <div class="max-w-6xl mx-auto bg-white shadow-xl rounded-3xl p-8 space-y-8">

        {{-- HEADER --}}
        <div class="text-center space-y-2 border-b border-yellow-200 pb-4">
            <p class="font-extrabold text-3xl text-yellow-800 flex items-center justify-center gap-2">
                🛒 Retail Customer Satisfaction Measurement Form
            </p>
            <p class="font-semibold text-yellow-700">Your feedback helps us improve our retail services!</p>
        </div>

        <form method="POST" action="{{ route('retail_feedback.store') }}" class="space-y-8">
            @csrf

            {{-- HIDDEN SYSTEM FIELDS --}}
            <input type="hidden" name="ticket_code" value="{{ Str::upper(Str::random(10)) }}">
            <input type="hidden" name="client_timestamp" value="{{ now() }}">
            <input type="hidden" name="service_point_id" value="1"> {{-- temporary --}}
            <input type="hidden" name="qr_code_id" value="">
            <input type="hidden" name="ip_address" value="{{ request()->ip() }}">
            <input type="hidden" name="session_hash" value="{{ hash('sha256', session()->getId()) }}">

            {{-- CUSTOMER INFO --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                <div class="md:col-span-2">
                    <label class="block font-medium mb-1">Customer Name (Optional)</label>
                    <input type="text" name="customer_name" class="border border-yellow-400 rounded-md p-2 w-full">
                </div>
                <div>
                    <label class="block font-medium mb-1">Date</label>
                    <input type="date" name="visit_date" class="border border-yellow-400 rounded-md p-2 w-full" required>
                </div>
                <div>
                    <label class="block font-medium mb-1">Sex</label>
                    <select name="sex" class="border border-yellow-400 rounded-md p-2 w-full" required>
                        <option value="" disabled selected hidden>Select</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>
                </div>
                <div>
                    <label class="block font-medium mb-1">Age</label>
                    <input type="number" name="age" class="border border-yellow-400 rounded-md p-2 w-full" min="0" required>
                </div>
                <div>
                    <label class="block font-medium mb-1">Region</label>
                    <input type="text" name="region" class="border border-yellow-400 rounded-md p-2 w-full" required>
                </div>
                <div>
                    <label class="block font-medium mb-1">Customer Type</label>
                    <select name="customer_type" class="border border-yellow-400 rounded-md p-2 w-full" required>
                        <option value="" disabled selected hidden>Select</option>
                        <option>In-store</option>
                        <option>Online</option>
                    </select>
                </div>
                <div>
                    <label class="block font-medium mb-1">Store Department</label>
                    <input type="text" name="store_department" class="border border-yellow-400 rounded-md p-2 w-full" required>
                </div>
            </div>

            {{-- DYNAMIC QUESTIONS --}}
            @foreach($questions->groupBy('group') as $group => $items)
            <div class="border border-yellow-200 rounded-2xl p-6 bg-yellow-50 shadow-sm space-y-6 overflow-x-auto">
                <h3 class="font-bold text-lg mb-4 border-b border-yellow-200 pb-2">
                    {{ $group==='SQD' ? 'Service Quality Dimensions (SQD)' : 'Citizen’s Charter (CC)' }}
                </h3>

                @if($group==='CC')
                @foreach($items as $q)
                @php $options = is_string($q->options)? json_decode($q->options,true):$q->options; @endphp
                <div class="mb-6">
                    <p class="font-medium mb-2">{{ strtoupper($q->code) }}. {{ $q->label }}</p>
                    <table class="min-w-max border border-yellow-300 text-center">
                        <thead class="bg-yellow-100">
                            <tr>@foreach($options as $v)<th class="border border-yellow-300 p-2">{{$v}}</th>@endforeach</tr>
                        </thead>
                        <tbody>
                            <tr class="bg-white hover:bg-yellow-50">
                                @foreach($options as $k=>$v)
                                <td class="border border-yellow-300 p-2">
                                    <input type="radio" name="answers[{{$q->code}}]" value="{{$k}}" required>
                                </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
                @endforeach
                @endif

                @if($group==='SQD')
                @php $sqdOptions = is_string($items->first()->options)? json_decode($items->first()->options,true):$items->first()->options; @endphp
                <table class="min-w-max border border-yellow-300 text-center">
                    <thead class="bg-yellow-100">
                        <tr>
                            <th class="border border-yellow-300 p-2 text-left">Questions</th>
                            @foreach($sqdOptions as $opt)<th class="border border-yellow-300 p-2">{{$opt}}</th>@endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $q)
                        <tr class="bg-white hover:bg-yellow-50">
                            <td class="border border-yellow-300 p-2 text-left">{{ strtoupper($q->code) }}. {{ $q->label }}</td>
                            @foreach($sqdOptions as $k=>$v)
                            <td class="border border-yellow-300 p-2">
                                <input type="radio" name="answers[{{$q->code}}]" value="{{$k}}" required>
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
            @endforeach

            {{-- COMMENTS --}}
            <div class="mt-8 border-t border-yellow-200 pt-6">
                <label class="font-medium block mb-2">Comments / Suggestions</label>
                <textarea name="comments" rows="4" class="border border-yellow-400 rounded-md p-2 w-full"></textarea>
            </div>

            {{-- SCANSERVE FEEDBACK --}}
            <div class="mt-4">
                <button type="button" onclick="document.getElementById('system-comment-box').classList.toggle('hidden')" class="text-sm text-yellow-600 hover:text-yellow-800">
                    Want to give feedback about ScanServe?
                </button>
                <div id="system-comment-box" class="hidden mt-4">
                    <label class="font-medium block mb-2">How can we improve ScanServe?</label>
                    <textarea name="system_comment" rows="4" class="border border-yellow-400 rounded-md p-2 w-full bg-yellow-100"></textarea>
                </div>
            </div>

            {{-- OVERALL SATISFACTION --}}
            <div class="mt-4">
                <label class="font-medium block mb-2">Overall Satisfaction</label>
                <select name="overall_rating" class="border border-yellow-400 rounded-md p-2 w-full" required>
                    <option value="" disabled selected hidden>Select your rating</option>
                    <option value="1">Very Dissatisfied</option>
                    <option value="2">Dissatisfied</option>
                    <option value="3">Neutral</option>
                    <option value="4">Satisfied</option>
                    <option value="5">Very Satisfied</option>
                </select>
            </div>

            <button class="w-full bg-yellow-600 text-white py-3 rounded-xl mt-6 hover:bg-yellow-700 transition">
                Submit Feedback
            </button>

            <div class="text-center text-xs text-gray-500 mt-4">
                &copy; ScanServe {{ date('Y') }}. All rights reserved.
            </div>

        </form>

        @if(session('success'))
        <div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 text-center animate-fade-in">

                <div class="mx-auto w-16 h-16 flex items-center justify-center rounded-full bg-yellow-100 mb-4">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <h2 class="text-xl font-bold text-gray-800 mb-2">
                    Feedback Submitted!
                </h2>

                <p class="text-gray-600 mb-6">
                    {{ session('success') }}
                </p>

                <button onclick="closeSuccessModal()" class="bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700 transition">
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
    </div>
</body>
</html>

