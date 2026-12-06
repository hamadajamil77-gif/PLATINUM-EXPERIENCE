@extends('admin.layouts.app')

@section('title', 'تعديل المستخدم')

@section('styles')
<style>
    .user-edit-page {
        color: #fff;
        max-width: 950px;
        margin: auto;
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
        margin-bottom: 7px;
    }

    .page-header p {
        color: #aaa;
        margin: 0;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 18px;
        background: #292338;
        color: #fff;
        border: 1px solid #493b60;
        border-radius: 10px;
        text-decoration: none;
    }

    .back-btn:hover {
        background: #3a2d50;
        color: #fff;
    }

    .form-card {
        background: #171421;
        border: 1px solid #30283f;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 22px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 22px;
        padding-bottom: 15px;
        border-bottom: 1px solid #30283f;
        color: #c4a5ff;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        margin-bottom: 9px;
        color: #ddd;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        background: #211c2d;
        border: 1px solid #403650;
        border-radius: 10px;
        padding: 13px 15px;
        color: #fff;
        outline: none;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #9b70e8;
        box-shadow: 0 0 0 3px rgba(155, 112, 232, .12);
    }

    .form-control option {
        background: #211c2d;
        color: #fff;
    }

    .form-control::placeholder {
        color: #81798e;
    }

    .form-hint {
        display: block;
        color: #999;
        font-size: 12px;
        margin-top: 8px;
    }

    .field-error {
        color: #ff7777;
        font-size: 13px;
        margin-top: 7px;
        display: block;
    }

    .alert-danger {
        background: rgba(220, 53, 69, .12);
        border: 1px solid rgba(220, 53, 69, .35);
        color: #ff929c;
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 20px;
    }

    .security-note {
        background: rgba(155, 112, 232, .09);
        border: 1px solid rgba(155, 112, 232, .25);
        border-radius: 12px;
        padding: 15px;
        color: #c8b6e8;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .submit-btn {
        border: none;
        background: linear-gradient(135deg, #7542bd, #a36ce5);
        color: #fff;
        border-radius: 10px;
        padding: 13px 25px;
        font-weight: 700;
        cursor: pointer;
    }

    .submit-btn:hover {
        filter: brightness(1.1);
    }

    .cancel-btn {
        background: #292338;
        color: #ddd;
        border: 1px solid #493b60;
        border-radius: 10px;
        padding: 13px 22px;
        text-decoration: none;
    }

    .cancel-btn:hover {
        background: #3a2d50;
        color: #fff;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 25px;
        padding: 16px;
        background: #211c2d;
        border-radius: 12px;
    }

    .user-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #7542bd, #a36ce5);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .user-info h4 {
        margin: 0 0 5px;
        font-size: 16px;
    }

    .user-info span {
        color: #aaa;
        font-size: 13px;
    }

    @media (max-width: 576px) {
        .form-card {
            padding: 18px;
        }

        .page-header h2 {
            font-size: 21px;
        }

        .form-actions>* {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
<div class="user-edit-page">

    <div class="page-header">
        <div>
            <h2>تعديل المستخدم</h2>
            <p>تحديث بيانات الحساب وإعداداته</p>
        </div>

        <a href="{{ route('admin.users.show', $user->id) }}" class="back-btn">
            <i class="fa-solid fa-arrow-right"></i>
            العودة للتفاصيل
        </a>
    </div>

    @if ($errors->any())
    <div class="alert-danger">
        <strong>يرجى مراجعة البيانات التالية:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="user-info">
        <div class="user-avatar">
            <i class="fa-solid fa-user"></i>
        </div>

        <div>
            <h4>{{ $user->name }}</h4>
            <span>{{ $user->email }}</span>
        </div>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="form-card">

            <div class="section-title">
                <i class="fa-solid fa-user-pen"></i>
                البيانات الأساسية
            </div>

            <div class="form-group">
                <label for="name">اسم المستخدم</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}"
                    placeholder="أدخل اسم المستخدم"
                    required>
            </div>

            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    value="{{ old('email', $user->email) }}"
                    placeholder="example@email.com"
                    required>
            </div>

        </div>

        <div class="form-card">

            <div class="section-title">
                <i class="fa-solid fa-lock"></i>
                تغيير كلمة المرور
            </div>

            <div class="security-note">
                <i class="fa-solid fa-shield-halved"></i>
                اترك حقول كلمة المرور فارغة إذا كنت لا تريد تغييرها.
                كلمة المرور الجديدة يجب أن تحتوي على 8 أحرف وأرقام على الأقل.
            </div>

            <div class="form-group">
                <label for="password">كلمة المرور الجديدة</label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="أدخل كلمة المرور الجديدة"
                    autocomplete="new-password">
            </div>

            <div class="form-group">
                <label for="password_confirmation">تأكيد كلمة المرور</label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-control"
                    placeholder="أعد كتابة كلمة المرور"
                    autocomplete="new-password">
            </div>

        </div>

        @if(auth()->user()->hasRole('Super Admin') || auth()->user()->can('manage_roles'))
        <div class="form-card">

            <div class="section-title">
                <i class="fa-solid fa-user-shield"></i>
                صلاحيات المستخدم
            </div>

            @php
            $currentRole = $user->roles->first();
            @endphp

            <div class="form-group">
                <label for="role">الدور الوظيفي</label>

                <select
                    name="role"
                    id="role"
                    class="form-control">
                    <option value="">
                        بدون دور إداري
                    </option>

                    @foreach($roles as $role)
                    <option
                        value="{{ $role->id }}"
                        @selected(
                        old('role', $currentRole?->id) == $role->id
                        )
                        >
                        {{ $role->name }}
                    </option>
                    @endforeach
                </select>

                <small class="form-hint">
                    اختيار الدور يحدد الصلاحيات المرتبطة بحساب المستخدم.
                </small>
            </div>

        </div>
        @endif

        <div class="form-actions">

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                حفظ التعديلات
            </button>

            <a href="{{ route('admin.users.show', $user->id) }}"
                class="cancel-btn">
                إلغاء
            </a>

        </div>

    </form>

</div>
@endsection