<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>
    <!-- 修正后的 Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* 修复 Laravel 分页图标过大的问题 */
        .pagination svg { width: 1.5rem; display: inline; }
        .pagination nav div:first-child { display: none; } /* 隐藏移动端分页文本 */
    </style>
</head>
<body class="bg-slate-50 p-4 md:p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <!-- 头部标题与操作 -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">User Management</h1>
                <p class="text-slate-500 text-sm">Manage your administrator and regular users here.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('users.export') }}" class="inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition-all text-sm font-medium shadow-sm">
                    Export Excel
                </a>
                <a href="{{ route('users.create') }}" class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-all text-sm font-medium shadow-sm">
                    + Add User
                </a>
                <button id="bulkDeleteBtn" class="inline-flex items-center bg-rose-500 hover:bg-rose-600 text-white px-4 py-2 rounded-lg transition-all text-sm font-medium shadow-sm">
                    Bulk Delete
                </button>
            </div>
        </div>

        <!-- 筛选栏 -->
        <div class="mb-6 flex items-center justify-between bg-slate-50 p-3 rounded-lg">
            <form action="{{ route('users.index') }}" method="GET" class="flex items-center gap-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Filter Status:</label>
                <select name="status" onchange="this.form.submit()" class="bg-white border border-slate-200 rounded-md px-3 py-1.5 text-sm text-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Users</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </form>
            <span class="text-xs text-slate-400">Total: {{ $users->total() }} records</span>
        </div>

        <!-- 表格区域 -->
        <div class="overflow-hidden border border-slate-100 rounded-lg">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-4 border-b w-10"><input type="checkbox" id="selectAll" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"></th>
                        <th class="p-4 border-b text-xs font-bold text-slate-500 uppercase tracking-wider">ID</th>
                        <th class="p-4 border-b text-xs font-bold text-slate-500 uppercase tracking-wider">User Info</th>
                        <th class="p-4 border-b text-xs font-bold text-slate-500 uppercase tracking-wider">Phone Number</th>
                        <th class="p-4 border-b text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="p-4 border-b text-xs font-bold text-slate-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-4"><input type="checkbox" class="user-checkbox rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" value="{{ $user->id }}"></td>
                        <td class="p-4 text-sm text-slate-500">#{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                        <td class="p-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-semibold text-slate-700">{{ $user->name }}</span>
                                <span class="text-xs text-slate-400">{{ $user->email }}</span>
                            </div>
                        </td>
                        <td class="p-4 text-sm text-slate-600">{{ $user->phone_number }}</td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->status == 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-rose-50 text-rose-700 border border-rose-100' }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $user->status == 'active' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td class="p-4">
                            <!-- 修改这里：增加 flex 和 items-center 确保对齐 -->
                            <div class="flex items-center gap-3">
                                <a href="{{ route('users.edit', $user->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-flex items-center m-0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 text-sm font-medium" onclick="return confirm('Soft delete this user?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-12 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-slate-300 text-4xl mb-2">Empty</span>
                                <p class="text-slate-400 text-sm">No users found matching your criteria.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 分页 -->
        <div class="mt-6 pagination">
            {{ $users->appends(request()->query())->links() }}
        </div>
    </div>

    <script>
        // 全选/反选逻辑
        document.getElementById('selectAll').onclick = function() {
            let checkboxes = document.querySelectorAll('.user-checkbox');
            for (let checkbox of checkboxes) {
                checkbox.checked = this.checked;
            }
        }

        // 批量删除逻辑
        document.getElementById('bulkDeleteBtn').onclick = function() {
            let selectedIds = Array.from(document.querySelectorAll('.user-checkbox:checked')).map(cb => cb.value);
            
            if (selectedIds.length === 0) {
                alert('Please select users to delete first.');
                return;
            }

            if (confirm('Are you sure you want to delete ' + selectedIds.length + ' selected users?')) {
                fetch("{{ route('users.mass-delete') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedIds })
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                });
            }
        }
    </script>
</body>
</html>