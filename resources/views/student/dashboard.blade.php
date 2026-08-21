<x-layouts.app title="Student Dashboard">

@php
    // ปรับปรุงการคำนวณเวลาให้ทำงานบน Timezone ของประเทศไทย
    $today = \Carbon\Carbon::now('Asia/Bangkok')->startOfDay();
    $assignmentsList = $assignments ?? [];

    $total = count($assignmentsList);
    $submittedCount = collect($assignmentsList)->where('submitted', true)->count();
    $notSubmittedCount = $total - $submittedCount;

    $dueSoonCount = collect($assignmentsList)->filter(function ($a) use ($today) {
        $deadline = $a['deadline'] ? \Carbon\Carbon::parse($a['deadline'])->timezone('Asia/Bangkok')->startOfDay() : null;
        if (!$deadline) return false;
        $daysLeft = $today->diffInDays($deadline, false);
        return !$a['submitted'] && $daysLeft >= 0 && $daysLeft <= 7;
    })->count();
@endphp

<div class="min-h-screen flex bg-[#f9fafb]">

    <x-student-sidebar />

    <main class="flex-1 relative pb-10">
        
        {{-- 🌟 ส่วน Topbar / Header 🌟 --}}
        <div class="flex justify-between items-start px-6 md:px-10 py-6">
            <div>
                @if($classroom)
                    <h1 class="text-[22px] font-bold text-[#3f4b5b]">ห้องเรียน: {{ $classroom->name }} ({{ $classroom->major }})</h1>
                @else
                    <h1 class="text-[22px] font-bold text-[#3f4b5b]">ยังไม่พบห้องเรียน</h1>
                @endif
            </div>

            <a href="{{ url('/student/profile') }}" class="flex items-center gap-3 cursor-pointer hover:opacity-80 transition">
                <div class="text-right">
                    <div class="text-sm font-semibold text-[#3f4b5b]">{{ Auth::user()->name ?? 'student1' }}</div>
                    <div class="text-xs text-gray-500">โปรไฟล์</div>
                </div>
                <div class="w-10 h-10 rounded-full bg-[#e2e8f0] flex items-center justify-center text-gray-500 shadow-sm border border-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
            </a>
        </div>

        <div class="max-w-7xl mx-auto px-6 md:px-10">

            @if($classroom)
                
                {{-- 📊 ส่วนแสดงการ์ดสถิติ (เพิ่มเข้ามาเพื่อให้สอดคล้องกับ Logic ด้านบน) 📊 --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
                    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-400 font-medium">งานมอบหมายทั้งหมด</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $total }} <span class="text-xs font-normal text-gray-500">รายการ</span></h3>
                        </div>
                        <div class="p-3 rounded-xl bg-blue-50 text-blue-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-400 font-medium">ส่งงานแล้ว</p>
                            <h3 class="text-2xl font-bold text-green-600 mt-1">{{ $submittedCount }} <span class="text-xs font-normal text-gray-500">รายการ</span></h3>
                        </div>
                        <div class="p-3 rounded-xl bg-green-50 text-green-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-400 font-medium">ยังไม่ได้ส่ง</p>
                            <h3 class="text-2xl font-bold text-orange-500 mt-1">{{ $notSubmittedCount }} <span class="text-xs font-normal text-gray-500">รายการ</span></h3>
                        </div>
                        <div class="p-3 rounded-xl bg-orange-50 text-orange-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-400 font-medium">ใกล้ครบกำหนด (ใน 7 วัน)</p>
                            <h3 class="text-2xl font-bold text-red-600 mt-1">{{ $dueSoonCount }} <span class="text-xs font-normal text-gray-500">รายการ</span></h3>
                        </div>
                        <div class="p-3 rounded-xl bg-red-50 text-red-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>

                {{-- 📝 รายการตารางงาน (Table List) 📝 --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-[#f8f9fa] text-[#8e98a8] text-sm font-bold border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-4">Assessment</th>
                                    <th class="px-6 py-4">Publish Date</th>
                                    <th class="px-6 py-4">Due Date</th>
                                    <th class="px-6 py-4">Submissions</th>
                                    <th class="px-6 py-4 text-right whitespace-nowrap"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-[#4a5568]">
                                @forelse ($assignmentsList as $a)
                                @php
                                    $publish = $a['publish_date'] ? \Carbon\Carbon::parse($a['publish_date'])->timezone('Asia/Bangkok') : null;
                                    $deadline = $a['deadline'] ? \Carbon\Carbon::parse($a['deadline'])->timezone('Asia/Bangkok') : null;
                                @endphp

                                <tr class="hover:bg-gray-50/80 transition bg-white">
                                    {{-- Column 1: Info --}}
                                    <td class="px-6 py-5 align-top w-[35%]">
                                        <div class="flex items-start gap-4">
                                            <div class="flex flex-col items-center gap-2 mt-1">
                                                <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                </div>
                                                <div class="bg-[#f0ad4e] p-0.5 rounded shadow-sm">
                                                    <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            
                                            <div>
                                                <h3 class="text-base font-bold text-gray-800">{{ $a['title'] }}</h3>
                                                <p class="text-sm text-gray-500 mt-1">by {{ $a['teacher_name'] ?? 'อาจารย์ผู้สอน' }}</p>
                                                <div class="flex items-center gap-3 mt-2">
                                                    <span class="bg-[#f3f4f6] text-gray-600 text-xs px-2 py-1 rounded font-medium">{{ $a['work_type'] ?? 'งานทั่วไป' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Column 2: Publish Date --}}
                                    <td class="px-6 py-5 align-top text-gray-500">
                                        <div class="text-sm font-medium text-gray-700">
                                            {{ $publish ? $publish->format('d M Y H:i') : 'ไม่มีกำหนดเริ่ม' }}
                                        </div>
                                    </td>

                                    {{-- Column 3: Due Date --}}
                                    <td class="px-6 py-5 align-top">
                                        <div class="text-sm font-medium {{ $deadline && $deadline->isPast() && !$a['submitted'] ? 'text-red-500 font-semibold' : 'text-gray-700' }}">
                                            {{ $deadline ? $deadline->format('d M Y H:i') : 'ไม่มีกำหนดส่ง' }}
                                        </div>
                                    </td>

                                    {{-- Column 4: Status --}}
                                    <td class="px-6 py-5 align-top">
                                        @if (($a['status'] ?? '') === 'Submitted' || ($a['submitted'] ?? false))
                                            <span class="inline-block bg-[#5cb85c] text-white text-xs px-3 py-1 rounded-full font-medium shadow-sm">Submitted</span>
                                        @elseif (($a['status'] ?? '') === 'Late Submitted')
                                            <span class="inline-block bg-[#f0ad4e] text-white text-xs px-3 py-1 rounded-full font-medium shadow-sm">Late Submitted</span>
                                        @else
                                            <span class="inline-block bg-white text-gray-500 text-xs px-3 py-1 rounded-full border border-gray-200 font-medium shadow-sm">Not Submitted</span>
                                        @endif
                                    </td>

                                    {{-- Column 5: Actions --}}
                                    <td class="px-6 py-5 align-top w-[20%] text-right">
                                        <div class="flex justify-end min-w-[150px]">
                                            @if ($a['submitted'] ?? false)
                                                <button type="button" 
                                                        data-files="{{ json_encode($a['files'] ?? []) }}"
                                                        onclick="openSubmitModal('{{ $a['id'] }}', '{{ $a['title'] }}', true, this)" 
                                                        class="px-4 py-2 text-sm font-medium text-white bg-[#5b8dd5] rounded-xl shadow-sm hover:bg-[#4a7bc0] transition flex items-center justify-center gap-2">
                                                    <span>Edit Submission</span>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                                </button>
                                            @else
                                                <button type="button" 
                                                        data-files="[]"
                                                        onclick="openSubmitModal('{{ $a['id'] }}', '{{ $a['title'] }}', false, this)" 
                                                        class="px-5 py-2.5 text-sm font-medium text-white bg-[#5b8dd5] rounded-xl shadow-sm hover:bg-[#4a7bc0] transition">
                                                    Submit
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                        ยังไม่มีรายการงานในห้องเรียนนี้
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl p-10 text-center border border-gray-200 text-gray-500 mt-4 shadow-sm">
                    ยังไม่พบข้อมูลห้องเรียนของคุณในขณะนี้
                </div>
            @endif

        </div>
    </main>
</div>

{{-- 📝 Modal (รองรับหลายไฟล์ + ดาวน์โหลด/ลบ) --}}
@if($classroom)
<div id="submitModal" class="hidden fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-50 flex justify-center items-center px-4 transition-opacity duration-300">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden transform transition-all scale-95 opacity-0 duration-300 flex flex-col max-h-[90vh]" id="modalContent">
        
        <form id="submitForm" action="{{ route('student.assignment.submit') }}" method="POST" enctype="multipart/form-data" class="flex flex-col overflow-hidden h-full">
            @csrf
            <input type="hidden" name="assignment_id" id="modalAssignmentId" value="">
            
            {{-- Header --}}
            <div class="px-6 pt-6 pb-4 border-b border-gray-100 flex justify-between items-start shrink-0">
                <div>
                    <h3 id="modalTitle" class="text-xl font-bold text-gray-800">ส่งงาน</h3>
                    <p id="modalAssignmentName" class="text-sm text-gray-500 mt-1 line-clamp-1 font-medium"></p>
                </div>
                <button type="button" onclick="closeSubmitModal()" class="text-gray-400 hover:text-red-500 transition-colors rounded-full p-1 hover:bg-red-50 focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="p-6 space-y-4 overflow-y-auto">
                
                {{-- ส่วนแสดงรายการไฟล์เดิมที่ส่งแล้ว --}}
                <div id="previousFileSection" class="hidden flex flex-col gap-2">
                    <span class="text-xs font-semibold text-blue-600 uppercase tracking-wide">ไฟล์ที่ส่งแล้ว</span>
                    <div id="fileListContainer" class="flex flex-col gap-2">
                        {{-- JS จะ Render DOM ลงที่นี่ --}}
                    </div>
                </div>

                {{-- ส่วนอัปโหลดไฟล์ใหม่ --}}
                <div>
                    <div class="flex items-center justify-center w-full">
                        <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-blue-50 hover:border-blue-400 transition-all group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                <div class="p-2.5 bg-white rounded-full shadow-sm mb-3 group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                </div>
                                <p class="mb-1 text-sm text-gray-600"><span class="font-semibold text-blue-600">คลิกเพื่อเลือกไฟล์</span> (เลือกได้หลายไฟล์)</p>
                                <p class="text-xs text-gray-400 mt-1" id="selectedFileName">แนบไฟล์เพิ่ม (สูงสุด 10MB)</p>
                            </div>
                            <input id="dropzone-file" type="file" name="files[]" multiple class="hidden" onchange="updateFileName(this)" />
                        </label>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 border-t border-gray-100 rounded-b-2xl shrink-0">
                <button type="button" onclick="closeSubmitModal()" class="px-4 py-2.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors focus:ring-2 focus:ring-gray-200 focus:outline-none">
                    ยกเลิก
                </button>
                <button type="submit" id="submitBtn" class="px-5 py-2.5 text-sm font-medium text-white bg-[#5b8dd5] rounded-lg hover:bg-[#4a7bc0] transition-colors shadow-sm focus:ring-2 focus:ring-blue-300 focus:outline-none flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    <span id="submitBtnText">ยืนยันการส่งงาน</span>
                </button>
            </div>
        </form>
        
    </div>
</div>

<script>
    function openSubmitModal(id, title, isSubmitted, btnElement) {
        const modal = document.getElementById('submitModal');
        const modalContent = document.getElementById('modalContent');
        
        document.getElementById('modalTitle').innerText = isSubmitted ? 'แก้ไขการส่งงาน' : 'ส่งงานใหม่';
        document.getElementById('modalAssignmentName').innerText = title;
        document.getElementById('modalAssignmentId').value = id;

        const fileInput = document.getElementById('dropzone-file');
        const prevSection = document.getElementById('previousFileSection');
        const fileListContainer = document.getElementById('fileListContainer');
        const btnText = document.getElementById('submitBtnText');

        let files = [];
        if (btnElement && btnElement.dataset.files) {
            try { files = JSON.parse(btnElement.dataset.files); } catch(e) {}
        }

        fileListContainer.innerHTML = '';

        if (files.length > 0) {
            prevSection.classList.remove('hidden');
            fileInput.removeAttribute('required'); 
            btnText.innerText = 'อัปเดตไฟล์งาน (ส่งเพิ่ม)';

            files.forEach(file => {
                const fileHtml = `
                    <div class="flex items-center justify-between bg-[#f8fafc] border border-blue-100 p-3 rounded-xl transition hover:border-blue-200" id="file-item-${file.id}">
                        <div class="flex items-center gap-3 overflow-hidden min-w-0 flex-1">
                            <svg class="w-5 h-5 text-blue-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>
                            <span class="text-sm text-gray-700 font-medium truncate" title="${file.name}">${file.name}</span>
                        </div>
                        <div class="flex items-center gap-1 shrink-0 ml-2">
                            <a href="${file.download_url}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="ดาวน์โหลด">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            </a>
                            <button type="button" onclick="deleteExistingFile('${file.id}')" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="ลบไฟล์">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                `;
                fileListContainer.insertAdjacentHTML('beforeend', fileHtml);
            });
        } else {
            prevSection.classList.add('hidden');
            fileInput.setAttribute('required', 'required');
            btnText.innerText = 'ยืนยันการส่งงาน';
        }

        document.getElementById('selectedFileName').innerText = 'แนบไฟล์เพิ่ม (สูงสุด 10MB)';
        fileInput.value = '';

        modal.classList.remove('hidden');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function closeSubmitModal() {
        const modal = document.getElementById('submitModal');
        const modalContent = document.getElementById('modalContent');
        
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }, 300);
    }

    function updateFileName(input) {
        const textElement = document.getElementById('selectedFileName');
        if (input.files && input.files.length > 0) {
            if (input.files.length === 1) {
                textElement.innerHTML = `<span class="text-blue-600 font-semibold">${input.files[0].name}</span>`;
            } else {
                textElement.innerHTML = `<span class="text-blue-600 font-semibold">เลือกไฟล์ทั้งหมด ${input.files.length} ไฟล์</span>`;
            }
        } else {
            textElement.innerText = 'แนบไฟล์เพิ่ม (สูงสุด 10MB)';
        }
    }

    async function deleteExistingFile(fileId) {
        if(confirm('คุณแน่ใจหรือไม่ว่าต้องการลบไฟล์นี้?')) {
            const fileItem = document.getElementById(`file-item-${fileId}`);
            if(fileItem) fileItem.style.opacity = '0.5';

            try {
                const response = await fetch(`/student/files/delete/${fileId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                if(data.success) {
                    fileItem.remove();
                    if(document.getElementById('fileListContainer').children.length === 0) {
                        document.getElementById('previousFileSection').classList.add('hidden');
                        document.getElementById('dropzone-file').setAttribute('required', 'required');
                        document.getElementById('submitBtnText').innerText = 'ยืนยันการส่งงาน';
                    }
                } else {
                    alert('ลบไฟล์ไม่สำเร็จ: ' + data.message);
                    if(fileItem) fileItem.style.opacity = '1';
                }
            } catch (error) {
                alert('เกิดข้อผิดพลาดในการเชื่อมต่อ');
                if(fileItem) fileItem.style.opacity = '1';
            }
        }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeSubmitModal();
    });
</script>
@endif

</x-layouts.app>ฟ