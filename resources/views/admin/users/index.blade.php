
@extends('admin.layouts.app')

@section('title', 'إدارة المستخدمين')

@section('styles')
<style>
    .users-page {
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
        font-size: 24px;
        margin: 0 0 7px;
        font-weight: 800;
    }

    .page-header p {
        color: #aaa;
        margin: 0;
        font-size: 13px;
    }

    .btn-add-user {
        background: linear-gradient(135deg, #9855ed, #7136bd);
        color: #fff;
        padding: 12px 20px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .2s;
    }

    .btn-add-user:hover {
        background: #a66aff;
        color: #fff;
        transform: translateY(-2px);
    }

    .alert-message {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 700;
    }

    .alert-success {
        background: rgba(46, 160, 110, .13);
        border: 1px solid rgba(46, 190, 130, .35);
        color: #78e0b2;
    }

    .alert-error {
        background: rgba(210, 55, 75, .13);
        border: 1px solid rgba(230, 70, 90, .35);
        color: #ff8998;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: linear-gradient(145deg, #191526, #111019);
        border: 1px solid rgba(164, 105, 255, .17);
        border-radius: 15px;
        padding: 20px;
    }

    .stat-card .stat-label {
        color: #aaa;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .stat-card .stat-value {
        font-size: 27px;
        font-weight: 800;
        color: #fff;
    }

    .stat-card .stat-icon {
        color: #b78aff;
        font-size: 20px;
        margin-bottom: 12px;
    }

    .content-card {
        background: #15131d;
        border: 1px solid rgba(164, 105, 255, .15);
        border-radius: 16px;
        overflow: hidden;
    }

    .filters {
        padding: 18px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        border-bottom: 1px solid #292533;
    }

    .filters input,
    .filters select {
        background: #0e0c14;
        border: 1px solid #393244;
        color: #fff;
        border-radius: 9px;
        padding: 11px 13px;
        outline: none;
        min-width: 180px;
    }

    .filters input {
        flex: 1;
    }

    .filters input:focus,
    .filters select:focus {
        border-color: #a56bff;
    }

    .btn-filter {
        background: #8747d8;
        color: #fff;
        border: 0;
        border-radius: 9px;
        padding: 10px 20px;
        cursor: pointer;
        font-weight: 700;
    }

    .btn-reset {
        background: #292533;
        color: #ddd;
        text-decoration: none;
        border-radius: 9px;
        padding: 10px 17px;
        display: inline-flex;
        align-items: center;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .users-table th {
        background: #1c1926;
        color: #bca3df;
        font-size: 12px;
        padding: 15px;
        text-align: right;
        white-space: nowrap;
    }

    .users-table td {
        padding: 15px;
        border-bottom: 1px solid #292533;
        color: #ddd;
        font-size: 13px;
        vertical-align: middle;
    }

    .users-table tr:hover td {
        background: rgba(164, 105, 255, .035);
    }

    .user-name {
        color: #c9a5ff;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .user-name:hover {
        color: #fff;
        text-decoration: underline;
    }

    .user-email {
        color: #999;
        font-size: 12px;
        direction: ltr;
        text-align: right;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        background: rgba(164, 105, 255, .13);
        color: #c9a5ff;
        font-size: 11px;
        margin: 2px;
    }

    .customer-badge {
        background: rgba(70, 170, 130, .12);
        color: #71d8ad;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 42px;
        color: #7652a5;
        margin-bottom: 15px;
    }

    .pagination-wrapper {
        padding: 18px;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: center;
    }

    .pagination-wrapper p {
        color: #aaa;
        font-size: 12px;
        text-align: center;
    }

    @media(max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .filters {
            flex-direction: column;
        }

        .filters input,
        .filters select,
        .btn-filter,
        .btn-reset {
            width: 100%;
        }

        .btn-add-user {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="users-page">

    <div class="page-header">
        <div>
            <h2>إدارة المستخدمين</h2>
            <p>عرض ومتابعة حسابات المستخدمين والأدوار المسندة إليهم</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="btn-add-user">
            <i class="fa-solid fa-user-plus"></i>
            إضافة مستخدم جديد
        </a>
    </div>

    {{-- رسائل العمليات --}}
    @if(session('success'))
        <div class="alert-message alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-message alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-message alert-error">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="stat-label">إجمالي المستخدمين</div>
            <div class="stat-value">{{ number_format($stats['total']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <div class="stat-label">حسابات الإدارة</div>
            <div class="stat-value">{{ number_format($stats['admins']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="stat-label">العملاء بدون أدوار إدارية</div>
            <div class="stat-value">{{ number_format($stats['customers']) }}</div>
        </div>

    </div>

    <div class="content-card">

        <form action="{{ route('admin.users.index') }}" method="GET" class="filters">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="ابحث بالاسم أو البريد الإلكتروني...">

            <select name="role">
                <option value="">كل الأدوار</option>

                @foreach($roles as $role)
                    <option
                        value="{{ $role->name }}"
                        {{ request('role') == $role->name ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-filter">
                <i class="fa-solid fa-filter"></i>
                بحث
            </button>

            <a href="{{ route('admin.users.index') }}" class="btn-reset">
                إعادة ضبط
            </a>

        </form>

        <div class="table-wrapper">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>المستخدم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الأدوار</th>
                        <th>تاريخ التسجيل</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>

                            <td>
                                <a
                                    href="{{ route('admin.users.show', $user->id) }}"
                                    class="user-name">
                                    {{ $user->name }}
                                </a>
                            </td>

                            <td>
                                <div class="user-email">
                                    {{ $user->email }}
                                </div>
                            </td>

                            <td>
                                @forelse($user->roles as $role)
                                    <span class="role-badge">
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <span class="role-badge customer-badge">
                                        عميل
                                    </span>
                                @endforelse
                            </td>

                            <td>
                                {{ $user->created_at?->format('Y-m-d') ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fa-solid fa-users-slash"></i>
                                    <h3>لا يوجد مستخدمون</h3>
                                    <p>لم يتم العثور على حسابات مطابقة لعملية البحث.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $users->links() }}
        </div>

    </div>

</div>
@endsection
