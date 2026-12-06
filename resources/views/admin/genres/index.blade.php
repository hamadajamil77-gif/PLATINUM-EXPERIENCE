@extends('admin.layouts.app')

@section('title', 'إدارة الأنواع الموسيقية')

@section('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h2 {
        color: #fff;
        font-size: 24px;
        margin: 0 0 6px;
    }

    .page-header p {
        color: #aaa;
        margin: 0;
        font-size: 13px;
    }

    .add-btn {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        padding: 11px 20px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 600;
        transition: .3s;
    }

    .add-btn:hover {
        color: #fff;
        transform: translateY(-2px);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: #191522;
        border: 1px solid #302640;
        border-radius: 12px;
        padding: 18px;
    }

    .stat-card span {
        color: #aaa;
        font-size: 13px;
    }

    .stat-card h3 {
        color: #fff;
        font-size: 25px;
        margin: 8px 0 0;
    }

    .content-card {
        background: #191522;
        border: 1px solid #302640;
        border-radius: 13px;
        overflow: hidden;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .genres-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .genres-table th {
        background: #211a2e;
        color: #c4a7ff;
        padding: 15px;
        text-align: right;
        font-size: 13px;
        white-space: nowrap;
    }

    .genres-table td {
        color: #ddd;
        padding: 14px 15px;
        border-bottom: 1px solid #302640;
        vertical-align: middle;
        font-size: 13px;
    }

    .genres-table tr:last-child td {
        border-bottom: none;
    }

    .genre-image {
        width: 48px;
        height: 48px;
        border-radius: 9px;
        object-fit: cover;
        background: #292235;
    }

    .genre-icon {
        width: 42px;
        height: 42px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #302344;
        color: #c4a7ff;
        font-size: 18px;
    }

    .genre-name {
        color: #fff;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .genre-slug {
        color: #888;
        font-size: 11px;
        direction: ltr;
        text-align: right;
    }

    .status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
    }

    .status.active {
        background: #123d2b;
        color: #4ade80;
    }

    .status.inactive {
        background: #452020;
        color: #f87171;
    }

    .count-badge {
        background: #302344;
        color: #c4a7ff;
        padding: 5px 10px;
        border-radius: 7px;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .action-btn {
        width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 12px;
    }

    .edit-btn {
        background: #302b19;
        color: #facc15;
    }

    .delete-btn {
        background: #451f28;
        color: #fb7185;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 45px;
        color: #7651a8;
        margin-bottom: 15px;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-success {
        background: #123d2b;
        color: #4ade80;
    }

    .alert-danger {
        background: #452020;
        color: #f87171;
    }

    .pagination-wrapper {
        padding: 18px;
    }

    @media(max-width: 600px) {
        .page-header h2 {
            font-size: 20px;
        }

        .add-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h2>إدارة الأنواع الموسيقية</h2>
        <p>إضافة وتنظيم وتصنيف الأنواع الموسيقية</p>
    </div>

    <a href="{{ route('admin.genres.create') }}" class="add-btn">
        <i class="fa-solid fa-plus"></i>
        إضافة نوع موسيقي
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fa-solid fa-check-circle"></i>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    <i class="fa-solid fa-exclamation-circle"></i>
    {{ session('error') }}
</div>
@endif

<div class="stats-grid">
    <div class="stat-card">
        <span>إجمالي الأنواع</span>
        <h3>{{ $genres->total() }}</h3>
    </div>

    <div class="stat-card">
        <span>الأنواع النشطة في الصفحة</span>
        <h3>{{ $genres->where('is_active', true)->count() }}</h3>
    </div>

    <div class="stat-card">
        <span>الأنواع غير النشطة في الصفحة</span>
        <h3>{{ $genres->where('is_active', false)->count() }}</h3>
    </div>
</div>

<div class="content-card">
    <div class="table-responsive">

        <table class="genres-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>النوع الموسيقي</th>
                    <th>الأيقونة</th>
                    <th>الفنانون</th>
                    <th>الفعاليات</th>
                    <th>الترتيب</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($genres as $genre)
                <tr>
                    <td>{{ $genre->id }}</td>

                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">

                            @if($genre->image)
                            <img
                                src="{{ asset('storage/' . $genre->image) }}"
                                class="genre-image"
                                alt="{{ $genre->name_ar }}">
                            @else
                            <div class="genre-icon">
                                <i class="fa-solid fa-music"></i>
                            </div>
                            @endif

                            <div>
                                <div class="genre-name">
                                    {{ $genre->name_ar }}
                                </div>

                                <div style="color:#aaa;font-size:12px;">
                                    {{ $genre->name_en }}
                                </div>

                                <div class="genre-slug">
                                    {{ $genre->slug }}
                                </div>
                            </div>

                        </div>
                    </td>

                    <td>
                        @if($genre->icon)
                        <span class="genre-icon">
                            <i class="{{ $genre->icon }}"></i>
                        </span>
                        @else
                        <span style="color:#777;">—</span>
                        @endif
                    </td>

                    <td>
                        <span class="count-badge">
                            {{ $genre->artists_count }}
                        </span>
                    </td>

                    <td>
                        <span class="count-badge">
                            {{ $genre->events_count }}
                        </span>
                    </td>

                    <td>{{ $genre->sort_order }}</td>

                    <td>
                        @if($genre->is_active)
                        <span class="status active">نشط</span>
                        @else
                        <span class="status inactive">غير نشط</span>
                        @endif
                    </td>

                    <td>
                        <div class="actions">

                            <a
                                href="{{ route('admin.genres.edit', $genre) }}"
                                class="action-btn edit-btn"
                                title="تعديل">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <form
                                action="{{ route('admin.genres.destroy', $genre) }}"
                                method="POST"
                                onsubmit="return confirm('هل أنت متأكد من حذف هذا النوع الموسيقي؟')">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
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
                            <i class="fa-solid fa-music"></i>
                            <h3 style="color:#fff;">لا توجد أنواع موسيقية</h3>
                            <p>ابدأ بإضافة أول نوع موسيقي إلى النظام.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    @if($genres->hasPages())
    <div class="pagination-wrapper">
        {{ $genres->links() }}
    </div>
    @endif
</div>

@endsection