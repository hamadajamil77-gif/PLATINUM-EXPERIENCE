
@extends('admin.layouts.app')

@section('title', 'إدارة المسارح والأماكن')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .page-header h1 {
        color: #fff;
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #aaa;
        margin: 0;
        font-size: 13px;
    }

    .add-btn {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        text-decoration: none;
        padding: 12px 20px;
        border-radius: 12px;
        font-weight: 700;
    }

    .add-btn:hover {
        color: #fff;
        opacity: .9;
    }

    .venues-card {
        background: #171321;
        border: 1px solid #30263e;
        border-radius: 16px;
        padding: 20px;
        overflow: hidden;
    }

    .search-input {
        width: 100%;
        max-width: 350px;
        padding: 12px 15px;
        border-radius: 10px;
        border: 1px solid #3b3150;
        background: #100d18;
        color: #fff;
        outline: none;
        margin-bottom: 20px;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .venues-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    .venues-table th {
        color: #a78bfa;
        font-size: 13px;
        padding: 15px 12px;
        text-align: right;
        background: #211a2d;
        white-space: nowrap;
    }

    .venues-table td {
        color: #eee;
        padding: 14px 12px;
        border-bottom: 1px solid #30263e;
        font-size: 13px;
        vertical-align: middle;
    }

    .venue-image {
        width: 55px;
        height: 48px;
        object-fit: cover;
        border-radius: 9px;
        background: #292033;
    }

    .venue-name {
        font-weight: 700;
        color: #fff;
    }

    .venue-name small {
        display: block;
        color: #999;
        margin-top: 5px;
        font-weight: 400;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .active {
        background: #123d2b;
        color: #4ade80;
    }

    .inactive {
        background: #452020;
        color: #f87171;
    }

    .action-btn {
        display: inline-block;
        padding: 8px 11px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        border: 0;
        cursor: pointer;
        margin: 2px;
        white-space: nowrap;
    }

    .edit-btn {
        background: #30234b;
        color: #c4b5fd;
    }

    .sections-btn {
        background: #173b48;
        color: #67e8f9;
    }

    .delete-btn {
        background: #451f2b;
        color: #fb7185;
    }

    .sections-btn:hover {
        background: #205468;
        color: #fff;
    }

    .edit-btn:hover {
        color: #fff;
    }

    .delete-btn:hover {
        color: #fff;
    }

    .section-count {
        display: inline-block;
        background: #30234b;
        color: #c4b5fd;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
    }

    .empty-state {
        text-align: center;
        padding: 45px 15px;
        color: #aaa;
    }

    .empty-state i {
        font-size: 38px;
        color: #8b5cf6;
        margin-bottom: 12px;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
    }

    .alert-success {
        background: #123d2b;
        color: #4ade80;
    }

    .alert-error {
        background: #452020;
        color: #f87171;
    }

    @media(max-width:600px) {
        .venues-card {
            padding: 12px;
        }

        .page-header h1 {
            font-size: 21px;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1>إدارة المسارح والأماكن</h1>
        <p>إضافة وتنظيم أماكن إقامة الفعاليات والحفلات.</p>
    </div>

    <a href="{{ route('admin.venues.create') }}" class="add-btn">
        <i class="fa-solid fa-plus"></i>
        إضافة مكان جديد
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif

<div class="venues-card">

    <input
        type="text"
        id="venueSearch"
        class="search-input"
        placeholder="ابحث عن مسرح أو مدينة...">

    <div class="table-wrap">
        <table class="venues-table">

            <thead>
                <tr>
                    <th>الصورة</th>
                    <th>اسم المكان</th>
                    <th>المدينة</th>
                    <th>السعة</th>
                    <th>الأقسام</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody id="venuesTable">

                @forelse($venues as $venue)

                    <tr>
                        <td>
                            @if($venue->image)
                                <img
                                    src="{{ asset('storage/'.$venue->image) }}"
                                    class="venue-image"
                                    alt="{{ $venue->name_ar }}">
                            @else
                                <div class="venue-image"
                                    style="display:flex;align-items:center;justify-content:center;">
                                    <i class="fa-solid fa-building" style="color:#a78bfa;"></i>
                                </div>
                            @endif
                        </td>

                        <td>
                            <div class="venue-name">
                                {{ $venue->name_ar }}
                                <small>{{ $venue->name_en }}</small>
                            </div>
                        </td>

                        <td>
                            {{ $venue->city?->name_ar ?? 'غير محدد' }}
                        </td>

                        <td>
                            {{ number_format($venue->capacity) }}
                            <small>شخص</small>
                        </td>

                        <td>
                            <span class="section-count">
                                {{ $venue->sections_count }} قسم
                            </span>
                        </td>

                        <td>
                            @if($venue->is_active)
                                <span class="status active">نشط</span>
                            @else
                                <span class="status inactive">غير نشط</span>
                            @endif
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.venues.sections.index', $venue) }}"
                                class="action-btn sections-btn">
                                <i class="fa-solid fa-layer-group"></i>
                                إدارة الأقسام
                            </a>

                            <a
                                href="{{ route('admin.venues.edit', $venue) }}"
                                class="action-btn edit-btn">
                                <i class="fa-solid fa-pen"></i>
                                تعديل
                            </a>

                            <form
                                action="{{ route('admin.venues.destroy', $venue) }}"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('هل أنت متأكد من حذف هذا المكان؟')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="action-btn delete-btn">
                                    <i class="fa-solid fa-trash"></i>
                                    حذف
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fa-solid fa-building"></i>
                                <h3>لا توجد أماكن حتى الآن</h3>
                                <p>ابدأ بإضافة أول مسرح أو مكان لإقامة الفعاليات.</p>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $venues->links() }}
    </div>

</div>

<script>
    document.getElementById('venueSearch').addEventListener('input', function() {
        let search = this.value.toLowerCase();

        document.querySelectorAll('#venuesTable tr').forEach(function(row) {
            row.style.display = row.innerText.toLowerCase().includes(search)
                ? ''
                : 'none';
        });
    });
</script>

@endsection
