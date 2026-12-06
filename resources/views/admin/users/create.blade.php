@extends('admin.layouts.app')

@section('title', 'إضافة مستخدم جديد')

@section('styles')
<style>
    .user-create-page {
        color: #fff;
        max-width: 900px;
        margin: auto;
    }

    .page-header {
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #aaa;
        font-size: 13px;
        margin: 0;
    }

    .form-card {
        background: linear-gradient(145deg, #191526, #111019);
        border: 1px solid rgba(164, 105, 255, .2);
        border-radius: 16px;
        padding: 25px;
    }

    .form-section-title {
        color: #c9a5ff;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 22px;
        padding-bottom: 13px;
        border-bottom: 1px solid #30283c;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #ddd;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .form-group label span {
        color: #ff7777;
    }

    .form-control {
        width: 100%;
        background: #0e0c14;
        border: 1px solid #393244;
        color: #fff;
        border-radius: 9px;
        padding: 13px 14px;
        outline: none;
        transition: .2s;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #a56bff;
        box-shadow: 0 0 0 3px rgba(165, 107, 255, .1);
    }

    .form-control option {
        background: #191526;
        color: #fff;
    }

    .form-hint {
        color: #888;
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.8;
    }

    .field-error {
        color: #ff7777;
        font-size: 12px;
        margin-top: 7px;
    }

    .form-control.is-invalid {
        border-color: #ff7777;
    }

    .form-actions {
        display: flex;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 12px;
        padding-top: 20px;
        border-top: 1px solid #30283c;
    }

    .btn-save,
    .btn-cancel {
        border: 0;
        border-radius: 9px;
        padding: 12px 22px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .2s;
    }

    .btn-save {
        background: linear-gradient(135deg, #9855ed, #7136bd);
        color: #fff;
    }

    .btn-cancel {
        background: #292533;
        color: #ddd;
    }

    .btn-save:hover {
        background: #a66aff;
        color: #fff;
        transform: translateY(-2px);
    }

    .btn-cancel:hover {
        background: #393244;
        color: #fff;
    }

    .security-note {
        background: rgba(70, 170, 130, .08);
        border: 1px solid rgba(70, 170, 130, .2);
        color: #9ce2c2;
        border-radius: 10px;
        padding: 13px;
        font-size: 12px;
        margin-bottom: 22px;
        line-height: 1.8;
    }

    .role-note {
        background: rgba(165, 107, 255, .08);
        border: 1px solid rgba(165, 107, 255, .18);
        color: #c9a5ff;
        border-radius: 9px;
        padding: 11px 13px;
        margin-top: 12px;
        font-size: 12px;
        line-height: 1.8;
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full-width {
            grid-column: auto;
        }

        .form-card {
            padding: 18px;
        }

        .btn-save,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="user-create-page">

    <div class="page-header">
        <h2>إضافة مستخدم جديد</h2>
        <p>إنشاء حساب جديد وتحديد دوره داخل النظام</p>
    </div>

    <div class="form-card">

        <div class="form-section-title">
            <i class="fa-solid fa-user-plus"></i>
            بيانات الحساب
        </div>

        <div class="security-note">
            <i class="fa-solid fa-shield-halved"></i>
            يتم حفظ كلمة المرور بشكل آمن، ولا يتم عرضها بعد إنشاء الحساب.
        </div>

        @if ($errors->any())
        <div class="field-error" style="margin-bottom: 18px;">
            يرجى مراجعة البيانات المدخلة وتصحيح الأخطاء الموضحة أسفل الحقول.
        </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>
                        الاسم الكامل <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="أدخل الاسم الكامل"
                        maxlength="255"
                        autocomplete="name"
                        required>

                    @error('name')
                    <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>
                        البريد الإلكتروني <span>*</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="example@email.com"
                        dir="ltr"
                        autocomplete="email"
                        required>

                    @error('email')
                    <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>
                        كلمة المرور <span>*</span>
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="8 أحرف على الأقل مع حروف وأرقام"
                        autocomplete="new-password"
                        required>

                    <div class="form-hint">
                        يجب أن تحتوي على 8 أحرف على الأقل وحروف وأرقام.
                    </div>

                    @error('password')
                    <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>
                        تأكيد كلمة المرور <span>*</span>
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="أعد كتابة كلمة المرور"
                        autocomplete="new-password"
                        required>
                </div>

                <div class="form-group full-width">
                    <label>دور المستخدم</label>

                    <select
                        name="role"
                        class="form-control @error('role') is-invalid @enderror">
                        <option value="">بدون دور إداري - مستخدم عادي</option>

                        @foreach($roles as $role)
                        <option
                            value="{{ $role->id }}"
                            {{ old('role') == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                        @endforeach
                    </select>

                    <div class="form-hint">
                        اختر الدور المناسب للمستخدم. الصلاحيات المرتبطة بالدور
                        ستُطبق تلقائياً حسب إعدادات النظام.
                    </div>

                    <div class="role-note">
                        <i class="fa-solid fa-circle-info"></i>
                        إسناد الأدوار الإدارية يجب أن يتم وفق صلاحيات المسؤول المخوّل.
                    </div>

                    @error('role')
                    <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-actions">

                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    إنشاء المستخدم
                </button>

                <a href="{{ route('admin.users.index') }}" class="btn-cancel">
                    <i class="fa-solid fa-xmark"></i>
                    إلغاء
                </a>

            </div>
        </form>

    </div>

</div>
@endsection