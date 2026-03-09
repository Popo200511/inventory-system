@extends('layouts.app')

@section('title', 'จัดการสินค้า')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-boxes text-primary mr-3"></i>จัดการสินค้า
            </h1>
            <p class="text-gray-600 mt-1">ระบบจัดการข้อมูลสินค้า (GOODS_NAME)</p>
        </div>
        <a href="{{ route('goods.create') }}" 
           class="inline-flex items-center justify-center px-6 py-3 bg-primary hover:bg-blue-700 text-white font-medium rounded-lg transition-all duration-200 shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 transform hover:-translate-y-0.5">
            <i class="fas fa-plus-circle mr-2"></i>
            เพิ่มสินค้าใหม่
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">สินค้าทั้งหมด</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $goods->total() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-box text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">มูลค่าสินค้ารวม</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($goods->sum('cost_unit'), 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">ราคาเฉลี่ย</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($goods->avg('cost_unit'), 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <input type="text" 
                           id="searchInput" 
                           placeholder="ค้นหารหัสสินค้า หรือชื่อสินค้า..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <button onclick="exportToExcel()" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-file-excel mr-2"></i>
                    Export Excel
                </button>
                <button onclick="window.print()" 
                        class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-print mr-2"></i>
                    พิมพ์
                </button>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" id="goodsTable">
                <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold">
                            <input type="checkbox" id="selectAll" class="rounded">
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">ลำดับ</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">
                            <i class="fas fa-barcode mr-2"></i>รหัสสินค้า
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">
                            <i class="fas fa-tag mr-2"></i>ชื่อสินค้า
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">
                            <i class="fas fa-dollar-sign mr-2"></i>ราคาต่อหน่วย
                        </th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">
                            <i class="fas fa-cogs mr-2"></i>จัดการ
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="tableBody">
                    @forelse($goods as $index => $item)
                    <tr class="hover:bg-gray-50 transition-colors group" data-id="{{ $item->Goods_id }}">
                        <td class="px-6 py-4">
                            <input type="checkbox" class="row-checkbox rounded" value="{{ $item->Goods_id }}">
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ $goods->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ $item->Goods_id }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center text-white font-bold mr-3">
                                    {{ substr($item->Goods_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $item->Goods_name }}</p>
                                    <p class="text-sm text-gray-500">รหัส: {{ $item->Goods_id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-lg font-bold text-green-600">
                                {{ number_format($item->cost_unit, 2) }}
                            </span>
                            <span class="text-sm text-gray-500">บาท</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('goods.show', $item->Goods_id) }}" 
                                   class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" 
                                   title="ดูรายละเอียด">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('goods.edit', $item->Goods_id) }}" 
                                   class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors" 
                                   title="แก้ไข">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="confirmDelete('{{ $item->Goods_id }}', '{{ $item->Goods_name }}')" 
                                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" 
                                        title="ลบ">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fas fa-inbox text-6xl mb-4"></i>
                                <p class="text-lg font-medium text-gray-600">ไม่มีข้อมูลสินค้า</p>
                                <p class="text-sm mt-1">เริ่มต้นโดยการเพิ่มสินค้าใหม่</p>
                                <a href="{{ route('goods.create') }}" 
                                   class="mt-4 inline-flex items-center px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                                    <i class="fas fa-plus mr-2"></i>เพิ่มสินค้าแรก
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($goods->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-sm text-gray-700">
                    แสดง <span class="font-medium">{{ $goods->firstItem() }}</span> 
                    ถึง <span class="font-medium">{{ $goods->lastItem() }}</span> 
                    จาก <span class="font-medium">{{ $goods->total() }}</span> รายการ
                </div>
                <div class="flex items-center gap-2">
                    {{ $goods->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Bulk Actions Bar (Hidden by default) -->
    <div id="bulkActions" class="fixed bottom-6 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white px-6 py-3 rounded-lg shadow-2xl hidden items-center gap-4 z-50">
        <span id="selectedCount">0 รายการที่เลือก</span>
        <div class="h-6 w-px bg-gray-600"></div>
        <button onclick="bulkDelete()" class="hover:text-red-400 transition-colors">
            <i class="fas fa-trash mr-2"></i>ลบที่เลือก
        </button>
        <button onclick="exportSelected()" class="hover:text-green-400 transition-colors">
            <i class="fas fa-download mr-2"></i>Export
        </button>
        <button onclick="clearSelection()" class="hover:text-gray-300 transition-colors">
            <i class="fas fa-times ml-2"></i>
        </button>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 transform transition-all">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">ยืนยันการลบ</h3>
            <p class="text-gray-600 mb-6">คุณต้องการลบสินค้า "<span id="deleteItemName" class="font-medium"></span>" หรือไม่? การกระทำนี้ไม่สามารถย้อนกลับได้</p>
            
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex gap-3 justify-center">
                    <button type="button" onclick="closeDeleteModal()" 
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        ยกเลิก
                    </button>
                    <button type="submit" 
                            class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                        <i class="fas fa-trash mr-2"></i>ยืนยันการลบ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .checkbox-wrapper input:checked {
        background-color: #3b82f6;
        border-color: #3b82f6;
    }
</style>
@endpush

@push('scripts')
<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tableBody tr');
        
        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });

    // Select All Checkbox
    document.getElementById('selectAll').addEventListener('change', function() {
        let checkboxes = document.querySelectorAll('.row-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateBulkActions();
    });

    // Individual Checkbox Change
    document.querySelectorAll('.row-checkbox').forEach(cb => {
        cb.addEventListener('change', updateBulkActions);
    });

    function updateBulkActions() {
        let checked = document.querySelectorAll('.row-checkbox:checked').length;
        let bulkActions = document.getElementById('bulkActions');
        let selectedCount = document.getElementById('selectedCount');
        
        if (checked > 0) {
            bulkActions.classList.remove('hidden');
            bulkActions.classList.add('flex');
            selectedCount.textContent = checked + ' รายการที่เลือก';
        } else {
            bulkActions.classList.add('hidden');
            bulkActions.classList.remove('flex');
        }
    }

    function clearSelection() {
        document.querySelectorAll('.row-checkbox, #selectAll').forEach(cb => cb.checked = false);
        updateBulkActions();
    }

    function bulkDelete() {
        let selected = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);
        if (confirm('คุณต้องการลบ ' + selected.length + ' รายการที่เลือก?')) {
            // Implement bulk delete logic here
            console.log('Deleting:', selected);
        }
    }

    function exportSelected() {
        let selected = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);
        console.log('Exporting:', selected);
    }

    // Delete Confirmation
    function confirmDelete(id, name) {
        document.getElementById('deleteItemName').textContent = name;
        document.getElementById('deleteForm').action = '/goods/' + id;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Export to Excel
    function exportToExcel() {
        let table = document.getElementById('goodsTable');
        let rows = table.querySelectorAll('tr');
        let csv = [];
        
        rows.forEach(row => {
            let cols = row.querySelectorAll('td, th');
            let rowData = [];
            cols.forEach((col, index) => {
                if (index > 0 && index < cols.length - 1) { // Skip checkbox and actions
                    rowData.push('"' + col.innerText.replace(/"/g, '""') + '"');
                }
            });
            if (rowData.length > 0) csv.push(rowData.join(','));
        });
        
        let blob = new Blob(['\uFEFF' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
        let link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'goods_' + new Date().toISOString().slice(0,10) + '.csv';
        link.click();
    }

    // Close modal on outside click
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    // Success notification
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'สำเร็จ!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
    });
    @endif

    @if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'เกิดข้อผิดพลาด!',
        text: '{{ session('error') }}',
        timer: 3000,
        showConfirmButton: false
    });
    @endif
</script>
@endpush