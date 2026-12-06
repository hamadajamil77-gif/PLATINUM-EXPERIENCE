@extends('admin.layouts.app')

@section('title', 'تفاصيل الدور')

@section('styles')
<style>
    .role-details {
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

    .details-card {
        background: #171522;
        border: 1px solid #ffffff12;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #ffffff12;
    }

    .role-name {
        font-size: 23px;
        font-weight: 800;
        color: #c4b5fd;
        margin-bottom: 12px;
    }

    .role-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .meta-badge {
        background: #8b5cf622;
        color: #c4b5fd;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
    }

    .permissions-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .permission-item {
        background: #211e2e;
        border: 1px solid #ffffff12;
        border-radius: 10px;
        padding: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #ddd;
        font-size: 13px;
        word-break: break-word;
    }

    .permission-item i {
        color: #a78bfa;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        min-width: 550px;
        border-collapse: collapse;
    }

    .custom-table th {
        color: #aaa;
        background: #211e2e;
        padding: 14px;
        font-size: 13px;
        text-align: right;
        white-space: nowrap;
    }

    .custom-table td {
        padding: 14px;
        border-bottom: 1px solid #ffffff10;
        color: #ddd;
        font-size: 13px;
    }

    .custom-table tr:last-child td {
        border-bottom: 0;
    }

    .user-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #8b5cf622;
        color: #c4b5fd;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        margin-left: 8px;
    }

    .empty-state {
        text-align: center;
        padding: 35px 15px;
        color: #999;
    }

    .empty-state i {
        font-size: 35px;
        color: #8b5cf6;
        margin-bottom: 12px;
    }

    .btn-edit {
        background: linear-gradient(135deg, #7c3aed, #a855f7);
        color: #fff;
        text-decoration: none;
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
    }

    .btn-edit:hover {
        color: #fff;
        opacity: .9;
    }

    .btn-back {
        background: #ffffff12;
        color: #ddd;
        text-decoration: none;
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 13px;
    }

    .btn-back:hover {
        color: #fff;
        background: #ffffff20;
    }

    @media(max-width: 992px) {
        .permissions-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 576px) {
        .permissions-grid {
            grid-template-columns: 1fr;
        }

        .details-card {
            padding: 16px;
        }
    }
</style>
@endsection

@section('content')
<div class="role-details">

    <div class="page-header">

        <div>
            <h2>
                <i class="fa-solid fa-shield-halved"></i>
                تفاصيل الدور
            </h2>

            <p>عرض معلومات الدور وصلاحياته والمستخدمين المرتبطين به.</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            @if($role->name !== 'Super Admin')
            <a href="{{ route('admin.roles.edit', $role->id) }}"
                class="btn-edit">
                <i class="fa-solid fa-pen"></i>
                تعديل الدور
            </a>
            @endif

            <a href="{{ route('admin.roles.index') }}"
                class="btn-back">
                <i class="fa-solid fa-arrow-right"></i>
                رجوع
            </a>

        </div>

    </div>

    <div class="details-card">

        <h4 class="section-title">
            <i class="fa-solid fa-circle-info"></i>
            المعلومات الأساسية
        </h4>

        <div class="role-name">
            {{ $role->name }}
        </div>

        <div class="role-meta">

            <span class="meta-badge">
                <i class="fa-solid fa-users"></i>
                {{ $role->users()->count() }} مستخدم
            </span>

            <span class="meta-badge">
                <i class="fa-solid fa-key"></i>
                {{ $role->permissions->count() }} صلاحية
            </span>

            <span class="meta-badge">
                <i class="fa-solid fa-calendar"></i>
                تاريخ الإنشاء:
                {{ $role->created_at?->format('Y-m-d') ?? 'غير متوفر' }}
            </span>

        </div>

    </div>

    <div class="details-card">

        <h4 class="section-title">
            <i class="fa-solid fa-key"></i>
            الصلاحيات الممنوحة
        </h4>

        @if($role->permissions->isNotEmpty())

        <div class="permissions-grid">

            @foreach($role->permissions as $permission)

            <div class="permission-item">
                <i class="fa-solid fa-circle-check"></i>
                {{ $permission->name }}
            </div>

            @endforeach

        </div>

        @else

        <div class="empty-state">
            <i class="fa-solid fa-lock"></i>
            <p>لا توجد صلاحيات مرتبطة بهذا الدور.</p>
        </div>

        @endif

    </div>

    <div class="details-card">

        <h4 class="section-title">
            <i class="fa-solid fa-users"></i>
            المستخدمون المرتبطون بالدور
        </h4>

        @if($users->count())

        <div class="table-responsive">

            <table class="custom-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>المستخدم</th>
                        <th>البريد الإلكتروني</th>
                        <th>رقم المستخدم</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($users as $user)

                    <tr>
                        <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>

                        <td>
                            <span class="user-avatar">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            {{ $user->name }}
                        </td>

                        <td>{{ $user->email }}</td>

                        <td>#{{ $user->id }}</td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>

        @else

        <div class="empty-state">
            <i class="fa-solid fa-user-slash"></i>
            <p>لا يوجد مستخدمون مرتبطون بهذا الدور حالياً.</p>
        </div>

        @endif

    </div>

</div>
@endsection