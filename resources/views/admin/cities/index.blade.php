@extends('admin.layouts.app')

@section('title', 'إدارة المدن')

@section('styles')
<style>
    .cities-page {
        direction: rtl;
        color: #fff;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .page-header h1 {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #9993aa;
        margin: 0;
        font-size: 13px;
    }

    .btn-add {
        background: linear-gradient(135deg, #a855f7, #6d28d9);
        color: #fff;
        padding: 12px 20px;
        border-radius: 11px;
        text-decoration: none;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        transition: .25s;
        border: none;
    }

    .btn-add:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px #9333ea45;
    }

    .cities-card {
        background: #171321;
        border: 1px solid #ffffff12;
        border-radius: 17px;
        overflow: hidden;
    }

    .table-toolbar {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        border-bottom: 1px solid #ffffff12;
    }

    .table-toolbar h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .search-box {
        position: relative;
        width: 280px;
        max-width: 100%;
    }

    .search-box i {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #91899f;
    }

    .search-box input {
        width: 100%;
        background: #0f0c17;
        border: 1px solid #ffffff17;
        border-radius: 9px;
        padding: 11px 38px 11px 12px;
        color: #fff;
        outline: none;
    }

    .search-box input:focus {
        border-color: #9333ea;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .cities-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .cities-table th {
        background: #201a2d;
        color: #aaa1bd;
        font-size: 12px;
        font-weight: 700;
        padding: 16px;
        text-align: right;
        white-space: nowrap;
    }

    .cities-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #ffffff0d;
        font-size: 13px;
        vertical-align: middle;
    }

    .cities-table tbody tr:hover {
        background: #ffffff06;
    }

    .city-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .city-image {
        width: 48px;
        height: 48px;
        border-radius: 11px;
        object-fit: cover;
        background: #302541;
    }

    .city-placeholder {
        width: 48px;
        height: 48px;
        border-radius: 11px;
        background: #302541;
        display: grid;
        place-items: center;
        color: #c084fc;
        font-size: 19px;
    }

    .city-name {
        font-weight: 700;
        color: #fff;
        margin-bottom: 4px;
    }

    .city-slug {
        font-size: 11px;
        color: #8e879c;
        direction: ltr;
        text-align: right;
    }

    .status {
        display: inline-flex;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-active {
        color: #4ade80;
        background: #16a34a20;
    }

    .status-inactive {
        color: #f87171;
        background: #dc262620;
    }

    .action-buttons {
        display: flex;
        gap: 7px;
    }

    .action-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 13px;
    }

    .edit-btn {
        color: #c084fc;
        background: #9333ea20;
    }

    .delete-btn {
        color: #f87171;
        background: #dc262620;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        color: #9993aa;
    }

    .empty-state i {
        font-size: 42px;
        color: #9333ea;
        margin-bottom: 15px;
    }

    .empty-state h3 {
        color: #fff;
        font-size: 17px;
        margin-bottom: 8px;
    }

    .pagination-wrapper {
        padding: 18px 20px;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: center;
    }

    .pagination-wrapper .pagination {
        margin: 0;
    }

    .pagination-wrapper .page-link {
        background: #211a30;
        border-color: #ffffff12;
        color: #fff;
    }

    .pagination-wrapper .active .page-link {
        background: #9333ea;
        border-color: #9333ea;
    }

    .alert-message {
        padding: 13px 17px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-success {
        background: #16a34a20;
        color: #4ade80;
    }

    .alert-danger {
        background: #dc262620;
        color: #f87171;
    }
</style>
@endsection

@section('content')
<div class="cities-page">

    <div class="page-header">
        <div>
            <h1>إدارة المدن</h1>
            <p>إدارة المدن التي تُقام فيها الفعاليات داخل المنصة</p>
        </div>

        <a href="{{ route('admin.cities.create') }}" class="btn-add">
            <i class="fa-solid fa-plus"></i>
            إضافة مدينة جديدة
        </a>
    </div>

    @if(session('success'))
    <div class="alert-message alert-success">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert-message alert-danger">
        <i class="fa-solid fa-circle-exclamation"></i>
        {{ session('error') }}
    </div>
    @endif

    <div class="cities-card">

        <div class="table-toolbar">
            <h3>
                <i class="fa-solid fa-city" style="color:#a855f7"></i>
                قائمة المدن
                <span style="color:#999;font-size:12px">
                    ({{ $cities->total() }})
                </span>
            </h3>

            <div class="search-box">
                <i class="fa-solid fa-search"></i>
                <input type="text" id="citySearch"
                    placeholder="ابحث عن مدينة...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="cities-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>المدينة</th>
                        <th>الدولة</th>
                        <th>عدد الأماكن</th>
                        <th>عدد الفعاليات</th>
                        <th>الترتيب</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody id="citiesTableBody">

                    @forelse($cities as $city)
                    <tr class="city-row">

                        <td>{{ $city->id }}</td>

                        <td>
                            <div class="city-info">
                                @if($city->image)
                                <img class="city-image"
                                    src="{{ asset('storage/'.$city->image) }}"
                                    alt="{{ $city->name_ar }}">
                                @else
                                <div class="city-placeholder">
                                    <i class="fa-solid fa-city"></i>
                                </div>
                                @endif

                                <div>
                                    <div class="city-name">
                                        {{ $city->name_ar }}
                                    </div>
                                    <div class="city-slug">
                                        {{ $city->slug }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            {{ $city->country_ar ?: '—' }}
                        </td>

                        <td>{{ $city->venues_count ?? $city->venues()->count() }}</td>

                        <td>{{ $city->events_count ?? $city->events()->count() }}</td>

                        <td>{{ $city->sort_order }}</td>

                        <td>
                            @if($city->is_active)
                            <span class="status status-active">نشطة</span>
                            @else
                            <span class="status status-inactive">غير نشطة</span>
                            @endif
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('admin.cities.edit', $city) }}"
                                    class="action-btn edit-btn"
                                    title="تعديل">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form action="{{ route('admin.cities.destroy', $city) }}"
                                    method="POST"
                                    onsubmit="return confirm('هل أنت متأكد من حذف هذه المدينة؟')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="action-btn delete-btn"
                                        title="حذف">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fa-solid fa-city"></i>
                                <h3>لا توجد مدن حالياً</h3>
                                <p>ابدأ بإضافة أول مدينة إلى المنصة</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $cities->links() }}
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('citySearch').addEventListener('input', function() {
        const search = this.value.toLowerCase().trim();

        document.querySelectorAll('.city-row').forEach(function(row) {
            row.style.display = row.innerText.toLowerCase().includes(search) ?
                '' :
                'none';
        });
    });
</script>
@endsection