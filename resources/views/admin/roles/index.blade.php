@extends('admin.layouts.app')

@section('title', 'إدارة الأدوار والصلاحيات')

@section('styles')
<style>
    .roles-page {
        color: #fff;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .page-header p {
        color: #aaa;
        margin: 0;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #7c3aed, #a855f7);
        color: #fff;
        border: 0;
        padding: 11px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
        transition: .2s;
    }

    .btn-primary-custom:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 20px #7c3aed55;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #171522;
        border: 1px solid #ffffff12;
        border-radius: 15px;
        padding: 22px;
    }

    .stat-card span {
        color: #aaa;
        font-size: 13px;
    }

    .stat-card h3 {
        font-size: 27px;
        font-weight: 800;
        margin: 10px 0 0;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #8b5cf622;
        color: #a78bfa;
        border-radius: 12px;
        margin-bottom: 13px;
        font-size: 19px;
    }

    .content-card {
        background: #171522;
        border: 1px solid #ffffff12;
        border-radius: 15px;
        overflow: hidden;
    }

    .card-header-custom {
        padding: 20px;
        border-bottom: 1px solid #ffffff12;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .card-header-custom h4 {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .search-form {
        display: flex;
        gap: 8px;
    }

    .search-form input {
        background: #211e2e;
        border: 1px solid #ffffff18;
        color: #fff;
        border-radius: 9px;
        padding: 9px 13px;
        outline: none;
    }

    .search-form input:focus {
        border-color: #8b5cf6;
    }

    .btn-search {
        background: #7c3aed;
        color: #fff;
        border: 0;
        border-radius: 9px;
        padding: 9px 15px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .roles-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .roles-table th {
        color: #aaa;
        font-size: 12px;
        font-weight: 600;
        padding: 15px 20px;
        background: #211e2e;
        white-space: nowrap;
    }

    .roles-table td {
        padding: 17px 20px;
        border-bottom: 1px solid #ffffff0d;
        vertical-align: middle;
    }

    .role-name {
        font-weight: 700;
        color: #fff;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: #8b5cf622;
        color: #c4b5fd;
    }

    .super-badge {
        background: #f59e0b22;
        color: #fbbf24;
    }

    .role-count {
        color: #c4b5fd;
        font-weight: 700;
    }

    .actions {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .action-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        text-decoration: none;
        border: 0;
        font-size: 13px;
    }

    .view-btn {
        background: #0ea5e922;
        color: #38bdf8;
    }

    .edit-btn {
        background: #8b5cf622;
        color: #a78bfa;
    }

    .delete-btn {
        background: #ef444422;
        color: #f87171;
    }

    .empty-state {
        padding: 55px 20px;
        text-align: center;
        color: #999;
    }

    .empty-state i {
        font-size: 40px;
        color: #8b5cf6;
        margin-bottom: 15px;
    }

    .pagination-wrapper {
        padding: 18px;
    }

    .pagination {
        justify-content: center;
        margin: 0;
    }

    .pagination .page-link {
        background: #211e2e;
        border-color: #ffffff15;
        color: #ddd;
    }

    .pagination .active .page-link {
        background: #7c3aed;
        border-color: #7c3aed;
    }

    .alert-custom {
        border: 0;
        border-radius: 10px;
        padding: 13px 17px;
        margin-bottom: 18px;
    }

    .alert-success-custom {
        background: #16a34a22;
        color: #4ade80;
    }

    .alert-danger-custom {
        background: #ef444422;
        color: #f87171;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .page-header {
            align-items: stretch;
        }

        .btn-primary-custom {
            text-align: center;
        }

        .card-header-custom {
            align-items: stretch;
        }

        .search-form {
            width: 100%;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
        }
    }
</style>
@endsection

@section('content')
<div class="roles-page">

    <div class="page-header">
        <div>
            <h2>إدارة الأدوار والصلاحيات</h2>
            <p>إدارة أدوار المستخدمين والتحكم في صلاحيات الوصول للنظام.</p>
        </div>

        <a href="{{ route('admin.roles.create') }}"
            class="btn-primary-custom">
            <i class="fa-solid fa-plus"></i>
            إضافة دور جديد
        </a>
    </div>

    @if(session('success'))
    <div class="alert-custom alert-success-custom">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert-custom alert-danger-custom">
        <i class="fa-solid fa-circle-exclamation"></i>
        {{ session('error') }}
    </div>
    @endif

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <span>إجمالي الأدوار</span>
            <h3>{{ number_format($stats['total']) }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <span>المستخدمون المرتبطون بأدوار</span>
            <h3>{{ number_format($stats['users']) }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-key"></i>
            </div>
            <span>إجمالي الصلاحيات</span>
            <h3>{{ number_format($stats['permissions']) }}</h3>
        </div>

    </div>

    <div class="content-card">

        <div class="card-header-custom">
            <h4>
                <i class="fa-solid fa-shield-halved"></i>
                قائمة الأدوار
            </h4>

            <form action="{{ route('admin.roles.index') }}"
                method="GET"
                class="search-form">

                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="ابحث عن دور...">

                <button type="submit" class="btn-search">
                    <i class="fa-solid fa-search"></i>
                    بحث
                </button>
            </form>
        </div>

        <div class="table-responsive">

            <table class="roles-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الدور</th>
                        <th>عدد المستخدمين</th>
                        <th>الصلاحيات</th>
                        <th>النوع</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($roles as $role)

                    <tr>
                        <td>{{ $roles->firstItem() + $loop->index }}</td>

                        <td>
                            <span class="role-name">
                                {{ $role->name }}
                            </span>
                        </td>

                        <td>
                            <span class="role-count">
                                {{ number_format($role->users_count) }}
                            </span>
                        </td>

                        <td>
                            <span class="role-badge">
                                {{ $role->permissions()->count() }} صلاحية
                            </span>
                        </td>

                        <td>
                            @if($role->name === 'Super Admin')
                            <span class="role-badge super-badge">
                                مسؤول النظام الأعلى
                            </span>
                            @else
                            <span class="role-badge">
                                دور إداري
                            </span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('admin.roles.show', $role->id) }}"
                                    class="action-btn view-btn"
                                    title="عرض التفاصيل">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                @if($role->name !== 'Super Admin')
                                <a href="{{ route('admin.roles.edit', $role->id) }}"
                                    class="action-btn edit-btn"
                                    title="تعديل">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                @if($role->users_count == 0)
                                <form action="{{ route('admin.roles.destroy', $role->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('هل أنت متأكد من حذف هذا الدور؟')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="action-btn delete-btn"
                                        title="حذف">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                                @endif

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-shield-halved"></i>
                                <h5>لا توجد أدوار</h5>
                                <p>لم يتم العثور على أدوار مطابقة لبحثك.</p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($roles->hasPages())
        <div class="pagination-wrapper">
            {{ $roles->links() }}
        </div>
        @endif

    </div>

</div>
@endsection