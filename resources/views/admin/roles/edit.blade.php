@extends('admin.layouts.app')

@section('title', 'تعديل الدور')

@section('styles')
<style>
    .role-form-page {
        color: #fff;
    }

    .page-header {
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

    .form-card {
        background: #171522;
        border: 1px solid #ffffff12;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #ffffff12;
    }

    .form-label {
        color: #ddd;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .form-control-custom {
        width: 100%;
        background: #211e2e;
        border: 1px solid #ffffff18;
        border-radius: 10px;
        padding: 12px 14px;
        color: #fff;
        outline: none;
    }

    .form-control-custom:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px #8b5cf622;
    }

    .permissions-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .permissions-header h4 {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .permission-actions {
        display: flex;
        gap: 8px;
    }

    .btn-small {
        border: 1px solid #8b5cf6;
        background: #8b5cf622;
        color: #c4b5fd;
        padding: 7px 12px;
        border-radius: 8px;
        font-size: 12px;
        cursor: pointer;
    }

    .permissions-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }

    .permission-item {
        background: #211e2e;
        border: 1px solid #ffffff12;
        border-radius: 10px;
        padding: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: .2s;
    }

    .permission-item:hover {
        border-color: #8b5cf6;
    }

    .permission-item input {
        width: 17px;
        height: 17px;
        accent-color: #8b5cf6;
        cursor: pointer;
        flex-shrink: 0;
    }

    .permission-item span {
        font-size: 13px;
        color: #ddd;
        word-break: break-word;
    }

    .permission-item:has(input:checked) {
        border-color: #8b5cf6;
        background: #8b5cf615;
    }

    .security-note {
        background: #f59e0b12;
        border: 1px solid #f59e0b30;
        color: #fcd34d;
        border-radius: 10px;
        padding: 14px;
        font-size: 13px;
        line-height: 1.8;
        margin-top: 20px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .btn-save {
        background: linear-gradient(135deg, #7c3aed, #a855f7);
        border: 0;
        color: #fff;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 700;
    }

    .btn-cancel {
        background: #ffffff12;
        color: #ddd;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
    }

    .btn-cancel:hover {
        color: #fff;
        background: #ffffff20;
    }

    .role-info {
        display: inline-block;
        background: #8b5cf622;
        color: #c4b5fd;
        border-radius: 20px;
        padding: 6px 12px;
        font-size: 12px;
        margin-bottom: 15px;
    }

    @media(max-width: 992px) {
        .permissions-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 576px) {
        .form-card {
            padding: 17px;
        }

        .permissions-grid {
            grid-template-columns: 1fr;
        }

        .permissions-header {
            align-items: stretch;
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')
<div class="role-form-page">

    <div class="page-header">
        <h2>
            <i class="fa-solid fa-pen-to-square"></i>
            تعديل الدور
        </h2>

        <p>تحديث اسم الدور والتحكم في صلاحياته.</p>
    </div>

    <div class="role-info">
        الدور الحالي: {{ $role->name }}
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>يرجى مراجعة الأخطاء التالية:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.roles.update', $role->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="form-card">

            <h4 class="section-title">
                <i class="fa-solid fa-circle-info"></i>
                معلومات الدور
            </h4>

            <div class="mb-3">
                <label class="form-label">اسم الدور</label>

                <input type="text"
                    name="name"
                    class="form-control-custom"
                    value="{{ old('name', $role->name) }}"
                    maxlength="255"
                    required>

                @error('name')
                <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="form-card">

            <div class="permissions-header">

                <h4>
                    <i class="fa-solid fa-key"></i>
                    صلاحيات الدور
                </h4>

                <div class="permission-actions">

                    <button type="button"
                        class="btn-small"
                        onclick="setPermissions(true)">
                        تحديد الكل
                    </button>

                    <button type="button"
                        class="btn-small"
                        onclick="setPermissions(false)">
                        إلغاء الكل
                    </button>

                </div>

            </div>

            @php
            $selectedPermissions = old(
            'permissions',
            $role->permissions->pluck('id')->toArray()
            );
            @endphp

            <div class="permissions-grid">

                @forelse($permissions as $permission)

                <label class="permission-item">

                    <input type="checkbox"
                        name="permissions[]"
                        value="{{ $permission->id }}"
                        class="permission-checkbox"
                        @checked(in_array(
                        $permission->id,
                    $selectedPermissions
                    ))>

                    <span>{{ $permission->name }}</span>

                </label>

                @empty

                <p class="text-muted">
                    لا توجد صلاحيات مسجلة في النظام.
                </p>

                @endforelse

            </div>

            @error('permissions')
            <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror

            @error('permissions.*')
            <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror

            <div class="security-note">
                <i class="fa-solid fa-triangle-exclamation"></i>
                لا تمنح الدور صلاحيات أعلى من صلاحيات حسابك.
                تأكد من مراجعة الصلاحيات قبل الحفظ.
            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn-save">
                <i class="fa-solid fa-floppy-disk"></i>
                حفظ التعديلات
            </button>

            <a href="{{ route('admin.roles.index') }}"
                class="btn-cancel">
                إلغاء
            </a>

        </div>

    </form>

</div>
@endsection

@section('scripts')
<script>
    function setPermissions(checked) {
        document.querySelectorAll('.permission-checkbox').forEach(function(checkbox) {
            checkbox.checked = checked;
        });
    }
</script>
@endsection