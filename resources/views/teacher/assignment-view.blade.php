<x-layouts.app title="Assignment Detail">

<div class="min-h-screen flex bg-slate-50 text-slate-800">

    <x-teacher-sidebar />

    <main class="flex-1 p-8 md:p-10 lg:p-12">

        {{-- แสดงชื่อ Assignment ที่ส่งมาจาก Controller --}}
        <div class="mb-10">
            <x-topbar-profile title="งาน — {{ $assignmentName ?? ($assignment['assignment_name'] ?? 'รายละเอียดงาน') }}" />
            
            <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800 tracking-tight">รายละเอียดการส่งงาน</h2>
                    <p class="text-slate-500 mt-1 text-sm">ตรวจสอบสถานะการส่งภาระงานและดาวน์โหลดไฟล์ของนักศึกษา</p>
                </div>

                {{-- 📅 เพิ่มกล่องแสดงกำหนดการส่งงาน (Publish & Due Dates) --}}
                <div class="flex flex-wrap items-center gap-3 bg-white px-4 py-3 rounded-2xl border border-slate-100 shadow-sm max-w-fit">
                    <div class="text-xs font-medium text-slate-400 border-r border-slate-200 pr-3 mr-1">
                        <span class="block text-slate-600 font-semibold mb-0.5">กำหนดการ</span>
                        Timeline ของงาน
                    </div>
                    <div class="text-sm">
                        <span class="text-slate-400">เริ่ม:</span>
                        <span class="font-semibold text-slate-700">
                            {{ isset($assignment['publish_date']) ? \Carbon\Carbon::parse($assignment['publish_date'])->format('d/m/Y H:i') : 'ไม่มีกำหนดเริ่ม' }}
                        </span>
                    </div>
                    <div class="text-slate-300">|</div>
                    <div class="text-sm">
                        <span class="text-rose-400 font-medium">สิ้นสุด:</span>
                        <span class="font-bold text-rose-600">
                            {{ isset($assignment['due_date']) ? \Carbon\Carbon::parse($assignment['due_date'])->format('d/m/Y H:i') : 'ไม่มีกำหนดส่ง' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-4 mb-8">
            <div class="px-5 py-2.5 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-semibold shadow-sm border border-emerald-200/60 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span>
                ส่งแล้ว: {{ $submitted ?? 0 }} คน
            </div>

            <div class="px-5 py-2.5 bg-rose-50 text-rose-600 rounded-xl text-sm font-semibold shadow-sm border border-rose-200/60 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-rose-500 inline-block"></span>
                ค้างส่ง: {{ $notSubmitted ?? 0 }} / ทั้งหมด {{ $totalStudents ?? 0 }} คน
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden mb-10">
            
            <div class="p-6 md:p-8 border-b border-slate-100 bg-slate-50/50">
                <h3 class="text-xl font-bold text-slate-700 flex items-center gap-2">
                    <span class="w-2 h-6 bg-[#F26522] rounded-full inline-block"></span>
                    สถานะการส่งรายบุคคล
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 text-sm uppercase tracking-wider bg-white">
                            <th class="p-5 font-semibold">รหัสนักศึกษา</th>
                            <th class="p-5 font-semibold">ชื่อนักศึกษา</th>
                            <th class="p-5 font-semibold">ไฟล์งาน</th>
                            <th class="p-5 font-semibold">วันที่ส่ง</th>
                            <th class="p-5 font-semibold text-right">การจัดการ</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-50">
                        @forelse($documents ?? ($assignment['students'] ?? []) as $doc)
                            @php
                                // ยืดหยุ่นรองรับกรณีที่ตัวแปรส่งมาเป็น Object หรือ Array
                                $doc = (object) $doc;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition duration-150">

                                {{-- รหัสนักศึกษา --}}
                                <td class="p-5 text-sm font-medium text-slate-600">
                                    {{ $doc->student_id ?? 'N/A' }}
                                </td>

                                {{-- ชื่อนักศึกษา --}}
                                <td class="p-5 font-semibold text-slate-700">
                                    {{ $doc->user ?? ($doc->name ?? 'ไม่ระบุชื่อ') }}
                                </td>

                                {{-- ไฟล์งาน --}}
                                <td class="p-5">
                                    @if(!empty($doc->file))
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-orange-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                                            </svg>
                                            <a href="/teacher/download/{{ $doc->id }}" class="text-orange-600 text-sm font-semibold hover:text-orange-700 hover:underline truncate max-w-[200px]">
                                                {{ $doc->name ?? 'ดาวน์โหลดไฟล์' }}
                                            </a>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-100">
                                            ยังไม่ส่ง
                                        </span>
                                    @endif
                                </td>

                                {{-- วันที่ส่ง --}}
                                <td class="p-5 text-sm text-slate-500 font-medium">
                                    {{ !empty($doc->date) ? \Carbon\Carbon::parse($doc->date)->format('d/m/Y H:i') : '-' }}
                                </td>

                                {{-- การจัดการ --}}
                                <td class="p-5 text-right">
                                    <div class="inline-flex items-center justify-end">
                                        @if(!empty($doc->file))
                                            <a href="/teacher/download/{{ $doc->id }}" 
                                               class="px-3 py-1.5 rounded-lg bg-orange-50 text-orange-700 border border-orange-200 shadow-sm hover:bg-orange-100 hover:border-orange-300 hover:shadow transition-all font-semibold text-sm flex items-center gap-1">
                                                ดาวน์โหลดไฟล์
                                            </a>
                                        @else
                                            <span class="text-slate-400 text-xs bg-slate-100 px-3 py-1.5 rounded-lg font-medium border border-slate-200/50 cursor-not-allowed">
                                                ไม่มีไฟล์ให้โหลด
                                            </span>
                                        @endif
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center py-4">
                                        <svg class="w-16 h-16 mb-4 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        <p class="text-base font-medium text-slate-500">ไม่มีรายชื่อนักศึกษาในขณะนี้</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

</x-layouts.app>