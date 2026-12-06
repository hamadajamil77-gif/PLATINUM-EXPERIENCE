@extends('admin.layouts.app')

@section('title', 'تفاصيل المستخدم')

@section('styles')
<style>
    .user-details {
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
        font-weight: 800;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #aaa;
        margin: 0;
        font-size: 13px;
    }

    .header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .back-btn,
    .edit-btn,
    .delete-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 9px;
        text-decoration: none;
        transition: .2s;
        cursor: pointer;
        font-family: inherit;
        font-size: 13px;
    }

    .back-btn {
        background: #292333;
        color: #fff;
        border: 1px solid #403650;
    }

    .back-btn:hover {
        background: #3a3049;
        color: #fff;
    }

    .edit-btn {
        background: linear-gradient(135deg, #7542bd, #a36ce5);
        color: #fff;
        border: 1px solid transparent;
        font-weight: 700;
    }

    .edit-btn:hover {
        filter: brightness(1.12);
        color: #fff;
    }

    .delete-btn {
        background: linear-gradient(135deg, #a9253d, #e0445b);
        color: #fff;
        border: 1px solid transparent;
        font-weight: 700;
    }

    .delete-btn:hover {
        filter: brightness(1.12);
        color: #fff;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .details-card {
        background: linear-gradient(145deg, #191526, #111019);
        border: 1px solid rgba(164, 105, 255, .17);
        border-radius: 16px;
        padding: 22px;
    }

    .details-card.full-width {
        grid-column: 1 / -1;
    }

    .card-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #c9a5ff;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 22px;
    }

    .card-title i {
        font-size: 18px;
    }

    .user-avatar {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: linear-gradient(135deg, #a56bff, #6234a0);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .user-main-name {
        font-size: 21px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .user-main-email {
        color: #aaa;
        font-size: 13px;
        direction: ltr;
        text-align: right;
    }

    .info-list {
        display: grid;
        gap: 15px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding-bottom: 13px;
        border-bottom: 1px solid #302a3a;
        font-size: 13px;
    }

    .info-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .info-label {
        color: #999;
    }

    .info-value {
        color: #fff;
        font-weight: 700;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .role-badge {
        display: inline-block;
        padding: 8px 13px;
        border-radius: 20px;
        background: rgba(164, 105, 255, .13);
        color: #c9a5ff;
        font-size: 12px;
        margin: 3px;
    }

    .permission-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .permission-item {
        background: #211d2b;
        border: 1px solid #342b43;
        padding: 11px 13px;
        border-radius: 9px;
        color: #ddd;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .permission-item i {
        color: #a978ed;
        margin-left: 7px;
    }

    .empty-message {
        color: #999;
        font-size: 13px;
        padding: 12px 0;
    }

    @media(max-width: 768px) {
        .details-grid {
            grid-template-columns: 1fr;
        }

        .details-card.full-width {
            grid-column: auto;
        }

        .permission-list {
            grid-template-columns: 1fr;
        }

        .info-item {
            flex-direction: column;
            gap: 7px;
        }
    }

    @media(max-width: 576px) {
        .header-actions {
            width: 100%;
        }

        .header-actions a,
        .header-actions form {
            flex: 1;
        }

        .header-actions button {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="user-details">

    <div class="page-header">
        <div>
            <h2>تفاصيل المستخدم</h2>
            <p>عرض بيانات الحساب والأدوار والصلاحيات</p>
        </div>

        <div class="header-actions">

            @if(auth()->user()->hasRole('Super Admin') || !$user->hasRole('Super Admin'))
            <a href="{{ route('admin.users.edit', $user->id) }}"
                class="edit-btn">
                <i class="fa-solid fa-user-pen"></i>
                تعديل المستخدم
            </a>
            @endif

            @if(auth()->id() !== $user->id && (auth()->user()->hasRole('Super Admin') || !$user->hasRole('Super Admin')))
            <form action="{{ route('admin.users.destroy', $user->id) }}"
                method="POST"
                onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟ لا يمكن التراجع عن هذا الإجراء.');">
                @csrf
                @method('DELETE')

                <button type="submit" class="delete-btn">
                    <i class="fa-solid fa-trash"></i>
                    حذف المستخدم
                </button>
            </form>
            @endif

            <a href="{{ route('admin.users.index') }}" class="back-btn">
                <i class="fa-solid fa-arrow-right"></i>
                العودة للمستخدمين
            </a>

        </div>
    </div>

    <div class="details-grid">

        <div class="details-card">
            <div class="card-title">
                <i class="fa-solid fa-user"></i>
                الملف الشخصي
            </div>

            <div class="user-avatar">
                {{ mb_substr($user->name ?? 'U', 0, 1) }}
            </div>

            <div class="user-main-name">
                {{ $user->name }}
            </div>

            <div class="user-main-email">
                {{ $user->email }}
            </div>
        </div>

        <div class="details-card">
            <div class="card-title">
                <i class="fa-solid fa-circle-info"></i>
                معلومات الحساب
            </div>

            <div class="info-list">

                <div class="info-item">
                    <span class="info-label">رقم المستخدم</span>
                    <span class="info-value">#{{ $user->id }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label">تاريخ التسجيل</span>
                    <span class="info-value">
                        {{ $user->created_at?->format('Y-m-d H:i') ?? '—' }}
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">آخر تحديث</span>
                    <span class="info-value">
                        {{ $user->updated_at?->format('Y-m-d H:i') ?? '—' }}
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">تأكيد البريد الإلكتروني</span>
                    <span class="info-value">
                        {{ $user->email_verified_at ? 'تم التحقق' : 'غير مؤكد' }}
                    </span>
                </div>

            </div>
        </div>

        <div class="details-card full-width">
            <div class="card-title">
                <i class="fa-solid fa-user-shield"></i>
                الأدوار المسندة
            </div>

            @forelse($user->roles as $role)
            <span class="role-badge">
                {{ $role->name }}
            </span>
            @empty
            <div class="empty-message">
                هذا المستخدم ليس لديه أي دور مسند.
            </div>
            @endforelse
        </div>

        <div class="details-card full-width">
            <div class="card-title">
                <i class="fa-solid fa-key"></i>
                الصلاحيات المباشرة
            </div>

            <div class="permission-list">
                @forelse($user->permissions as $permission)
                <div class="permission-item">
                    <i class="fa-solid fa-check-circle"></i>
                    {{ $permission->name }}
                </div>
                @empty
                <div class="empty-message">
                    لا توجد صلاحيات مباشرة لهذا المستخدم.
                </div>
                @endforelse
            </div>
        </div>

        <div class="details-card full-width">
            <div class="card-title">
                <i class="fa-solid fa-shield-halved"></i>
                صلاحيات الأدوار
            </div>

            @php
            $rolePermissions = $user->getPermissionsViaRoles();
            @endphp

            <div class="permission-list">
                @forelse($rolePermissions as $permission)
                <div class="permission-item">
                    <i class="fa-solid fa-check-circle"></i>
                    {{ $permission->name }}
                </div>
                @empty
                <div class="empty-message">
                    لا توجد صلاحيات مرتبطة بأدوار المستخدم.
                </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection