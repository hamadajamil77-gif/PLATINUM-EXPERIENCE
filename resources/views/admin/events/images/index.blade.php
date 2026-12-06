@extends('admin.layouts.app')

@section('title', 'صور الفعالية')
@section('page-title', 'إدارة صور الفعالية')

@section('styles')
<style>
    .images-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .event-info,
    .upload-card {
        background: #151122;
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .event-info h2 {
        font-size: 19px;
        margin-bottom: 7px;
    }

    .event-info p {
        color: #9992aa;
        font-size: 12px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .upload-area {
        display: block;
        border: 2px dashed rgba(168, 121, 255, .4);
        border-radius: 13px;
        padding: 35px 20px;
        text-align: center;
        cursor: pointer;
        background: rgba(168, 121, 255, .04);
    }

    .upload-area:hover {
        border-color: #a879ff;
        background: rgba(168, 121, 255, .08);
    }

    .upload-area i {
        font-size: 35px;
        color: #c5a4ff;
        margin-bottom: 13px;
    }

    .upload-area h3 {
        font-size: 14px;
        margin-bottom: 7px;
    }

    .upload-area p {
        color: #9992aa;
        font-size: 11px;
    }

    .upload-area input {
        display: none;
    }

    .selected-files {
        color: #c5a4ff;
        font-size: 12px;
        margin-top: 13px;
    }

    .primary-btn {
        border: 0;
        background: linear-gradient(135deg, #a879ff, #7541c7);
        color: white;
        padding: 11px 23px;
        border-radius: 9px;
        font-family: inherit;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
        margin-top: 17px;
    }

    .images-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 18px;
    }

    .image-card {
        background: #151122;
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 14px;
        overflow: hidden;
    }

    .image-wrapper {
        height: 190px;
        position: relative;
        background: #0d0a16;
    }

    .image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .primary-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #a879ff;
        color: #fff;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .image-actions {
        padding: 13px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .action-btn {
        flex: 1;
        border: 1px solid rgba(255, 255, 255, .1);
        border-radius: 8px;
        padding: 9px 5px;
        background: rgba(255, 255, 255, .04);
        color: #ddd5eb;
        font-family: inherit;
        font-size: 10px;
        cursor: pointer;
        text-align: center;
        white-space: nowrap;
    }

    .action-btn:hover {
        border-color: #a879ff;
        color: #c5a4ff;
    }

    .delete-btn:hover {
        border-color: #ef5350;
        color: #ef5350;
    }

    .edit-form {
        display: none;
        padding: 13px;
        border-top: 1px solid rgba(255, 255, 255, .08);
        background: #1b1529;
    }

    .edit-form.active {
        display: block;
    }

    .edit-form label {
        display: block;
        color: #c5a4ff;
        font-size: 11px;
        margin-bottom: 9px;
    }

    .edit-form input[type="file"] {
        width: 100%;
        color: #ddd;
        font-size: 11px;
        margin-bottom: 10px;
    }

    .edit-preview {
        display: none;
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
        margin: 10px 0;
    }

    .edit-buttons {
        display: flex;
        gap: 7px;
    }

    .save-edit {
        background: #7541c7;
        color: #fff;
        border: 0;
    }

    .cancel-edit {
        background: #30283c;
        color: #ddd;
        border: 0;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        background: #151122;
        border-radius: 14px;
        color: #9992aa;
    }

    .empty-state i {
        font-size: 42px;
        color: #6e5b8c;
        margin-bottom: 15px;
    }

    .alert-success {
        background: rgba(46, 204, 113, .12);
        color: #62dc91;
        border: 1px solid rgba(46, 204, 113, .2);
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 12px;
    }

    .alert-error {
        background: rgba(239, 83, 80, .12);
        color: #ff8582;
        border: 1px solid rgba(239, 83, 80, .2);
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 12px;
    }

    @media(max-width:600px) {
        .images-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .image-wrapper {
            height: 135px;
        }

        .image-actions {
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')

<div class="images-header">
    <div>
        <h2 style="font-size:20px;font-weight:800;">معرض صور الفعالية</h2>
        <p style="color:#9992aa;font-size:12px;margin-top:5px;">
            إدارة الصور الخاصة بالفعالية وتحديد الصورة الرئيسية
        </p>
    </div>

    <a href="{{ route('admin.events.index') }}"
        style="background:#211a31;padding:10px 17px;border-radius:9px;font-size:12px;">
        <i class="fa-solid fa-arrow-right"></i>
        العودة للفعاليات
    </a>
</div>

@if(session('success'))
<div class="alert-success">
    <i class="fa-solid fa-circle-check"></i>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert-error">
    @foreach($errors->all() as $error)
    <div>{{ $error }}</div>
    @endforeach
</div>
@endif

<div class="event-info">
    <h2>{{ $event->title_ar }}</h2>
    <p>
        <i class="fa-solid fa-images"></i>
        عدد الصور: {{ $images->count() }}
    </p>
</div>

{{-- رفع صور متعددة --}}
<div class="upload-card">
    <h3 class="section-title">
        <i class="fa-solid fa-cloud-arrow-up" style="color:#c5a4ff;"></i>
        رفع صور جديدة
    </h3>

    <form action="{{ route('admin.events.images.store', $event) }}"
        method="POST"
        enctype="multipart/form-data">
        @csrf

        <label class="upload-area" for="images">
            <i class="fa-solid fa-images"></i>
            <h3>اضغط لاختيار الصور</h3>
            <p>JPG - JPEG - PNG - WEBP | الحد الأقصى 5MB للصورة</p>

            <input type="file"
                id="images"
                name="images[]"
                accept="image/jpeg,image/png,image/webp"
                multiple
                required>

            <div class="selected-files" id="selectedFiles"></div>
        </label>

        <button type="submit" class="primary-btn">
            <i class="fa-solid fa-upload"></i>
            رفع الصور
        </button>
    </form>
</div>

<h3 class="section-title">الصور المرفوعة</h3>

@if($images->count())

<div class="images-grid">

    @foreach($images as $image)

    <div class="image-card">

        <div class="image-wrapper">
            <img src="{{ asset('storage/' . $image->image) }}"
                alt="{{ $image->alt_ar ?: $event->title_ar }}">

            @if($image->is_primary)
            <span class="primary-badge">
                <i class="fa-solid fa-star"></i>
                الصورة الرئيسية
            </span>
            @endif
        </div>

        <div class="image-actions">

            {{-- تعديل الصورة --}}
            <button type="button"
                class="action-btn"
                onclick="toggleEdit({{ $image->id }})">
                <i class="fa-solid fa-pen"></i>
                تعديل الصورة
            </button>

            {{-- تحديد الصورة الرئيسية --}}
            @if(!$image->is_primary)
            <form action="{{ route('admin.events.images.primary', [$event, $image]) }}"
                method="POST"
                style="flex:1;">
                @csrf
                @method('PATCH')

                <button type="submit" class="action-btn" style="width:100%;">
                    <i class="fa-solid fa-star"></i>
                    رئيسية
                </button>
            </form>
            @endif

            {{-- حذف الصورة --}}
            <form action="{{ route('admin.events.images.destroy', [$event, $image]) }}"
                method="POST"
                style="flex:1;"
                onsubmit="return confirm('هل أنت متأكد من حذف هذه الصورة؟');">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="action-btn delete-btn"
                    style="width:100%;">
                    <i class="fa-solid fa-trash"></i>
                    حذف
                </button>
            </form>

        </div>

        {{-- نموذج تعديل هذه الصورة فقط --}}
        <form id="editForm{{ $image->id }}"
            class="edit-form"
            action="{{ route('admin.events.images.update', [$event, $image]) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label for="replacement{{ $image->id }}">
                اختر الصورة البديلة
            </label>

            <input type="file"
                id="replacement{{ $image->id }}"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                required
                onchange="previewReplacement(this, {{ $image->id }})">

            <img id="preview{{ $image->id }}"
                class="edit-preview"
                alt="معاينة الصورة الجديدة">

            <div class="edit-buttons">
                <button type="submit" class="action-btn save-edit">
                    <i class="fa-solid fa-check"></i>
                    حفظ التعديل
                </button>

                <button type="button"
                    class="action-btn cancel-edit"
                    onclick="cancelEdit({{ $image->id }})">
                    إلغاء
                </button>
            </div>
        </form>

    </div>

    @endforeach

</div>

@else

<div class="empty-state">
    <i class="fa-regular fa-images"></i>
    <h3 style="color:#fff;font-size:15px;margin-bottom:8px;">
        لا توجد صور حالياً
    </h3>
    <p style="font-size:12px;">ارفع الصور لتظهر هنا</p>
</div>

@endif

@endsection

@section('scripts')
<script>
    // عرض عدد الصور المختارة للإضافة
    document.getElementById('images').addEventListener('change', function() {
        const files = Array.from(this.files);
        const output = document.getElementById('selectedFiles');

        output.textContent = files.length ?
            'تم اختيار ' + files.length + ' صورة' :
            '';
    });

    // فتح نموذج تعديل صورة محددة
    function toggleEdit(id) {
        const form = document.getElementById('editForm' + id);
        form.classList.toggle('active');
    }

    // معاينة الصورة البديلة
    function previewReplacement(input, id) {
        const preview = document.getElementById('preview' + id);

        if (input.files && input.files[0]) {
            const file = input.files[0];

            if (!file.type.startsWith('image/')) {
                alert('يرجى اختيار ملف صورة صحيح.');
                input.value = '';
                preview.style.display = 'none';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('حجم الصورة يجب ألا يتجاوز 5 ميجابايت.');
                input.value = '';
                preview.style.display = 'none';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        }
    }

    // إلغاء تعديل الصورة
    function cancelEdit(id) {
        const form = document.getElementById('editForm' + id);

        form.reset();
        form.classList.remove('active');

        const preview = document.getElementById('preview' + id);
        preview.src = '';
        preview.style.display = 'none';
    }
</script>
@endsection