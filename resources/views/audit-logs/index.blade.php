@extends('layouts.master')

@section('title') Pharmacy Inventory | Audit Trail @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Audit Trail</h5>
        <p class="text-xs text-textmuted mb-0">Security and accountability log for inventory, sales, and user changes.</p>
    </div>
</div>

<div class="box">
    <div class="box-header">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="grid grid-cols-12 gap-3 w-full">
            <div class="col-span-12 md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search user, action, or entity...">
            </div>
            <div class="col-span-6 md:col-span-4">
                <select name="action" class="form-control">
                    <option value="">All Actions</option>
                    @foreach ($actions as $action)
                        <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-6 md:col-span-3 flex gap-2">
                <button type="submit" class="ti-btn ti-btn-primary-full text-white w-full !mb-0">Filter</button>
                <a href="{{ route('audit-logs.index') }}" class="ti-btn ti-btn-light !mb-0">Reset</a>
            </div>
        </form>
    </div>

    <div class="box-body">
        <div class="table-responsive">
            <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                <thead class="bg-light dark:bg-black/20">
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Entity</th>
                        <th>Details (JSON)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('M d, Y h:i A') }}</td>
                            <td class="font-medium">{{ $log->user->name }}</td>
                            <td><span class="badge bg-primary/10 text-primary">{{ $log->action }}</span></td>
                            <td>{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                            <td class="text-xs">
                                <code class="whitespace-normal break-all">{{ json_encode($log->changes) }}</code>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-textmuted">No audit logs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer">
        {{ $logs->links() }}
    </div>
</div>
@endsection
