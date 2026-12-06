@extends('admin.layouts.app')

@section('title', 'إدارة الفنانين')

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
        margin: 0;
    }

    .add-btn {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        padding: 11px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: .2s;
    }

    .add-btn:hover {
        color: #fff;
        transform: translateY(-2px);
    }

    .table-card {
        background: #171525;
        border: 1px solid #302943;
        border-radius: 15px;
        padding: 20px;
        overflow-x: auto;
    }

    .artists-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .artists-table th {
        color: #b9a9d9;
        background: #211c32;
        padding: 14px;
        text-align: right;
        font-size: 13px;
        white-space: nowrap;
    }

    .artists-table td {
        color: #eee;
        padding: 13px 14px;
        border-bottom: 1px solid #302943;
        vertical-align: middle;
    }

    .artist-image {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        object-fit: cover;
        background: #29233a;
    }

    .no-image {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        background: #29233a;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9b8bb8;
        font-size: 20px;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
    }

    .active {
        background: #123d2b;
        color: #4ade80;
    }

    .inactive {
        background: #442020;
        color: #f87171;
    }

    .featured {
        background: #453510;
        color: #facc15;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .action-btn {
        border: 0;
        padding: 7px 11px;
        border-radius: 7px;
        text-decoration: none;
        color: #fff;
        font-size: 12px;
        cursor: pointer;
    }

    .edit-btn {
        background: #6240a5;
    }

    .delete-btn {
        background: #9f3030;
    }

    .empty-state {
        text-align: center;
        padding: 45px 15px;
        color: #a99cbd;
    }

    .empty-state i {
        font-size: 45px;
        margin-bottom: 15px;
        color: #7053a8;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
    }

    .success-alert {
        background: #123d2b;
        color: #4ade80;
    }

    .error-alert {
        background: #442020;
        color: #f87171;
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h2>
        <i class="fas fa-microphone-alt"></i>
        إدارة الفنانين
    </h2>

    <a href="{{ route('admin.artists.create') }}" class="add-btn">
        <i class="fas fa-plus"></i>
        إضافة فنان جديد
    </a>
</div>

@if(session('success'))
<div class="alert success-alert">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert error-alert">
    {{ session('error') }}
</div>
@endif

<div class="table-card">

    @if($artists->count())

    <table class="artists-table">
        <thead>
            <tr>
                <th>#</th>
                <th>الصورة</th>
                <th>اسم الفنان</th>
                <th>الدولة</th>
                <th>الحالة</th>
                <th>مميز</th>
                <th>الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($artists as $artist)
            <tr>
                <td>{{ $artist->id }}</td>

                <td>
                    @if($artist->image)
                    <img
                        src="{{ asset('storage/' . $artist->image) }}"
                        class="artist-image"
                        alt="{{ $artist->name_ar }}">
                    @else
                    <div class="no-image">
                        <i class="fas fa-user"></i>
                    </div>
                    @endif
                </td>

                <td>
                    <strong>{{ $artist->name_ar }}</strong>
                    <br>
                    <small style="color:#9b8bb8;">
                        {{ $artist->name_en }}
                    </small>
                </td>

                <td>{{ $artist->country_ar ?: '—' }}</td>

                <td>
                    @if($artist->is_active)
                    <span class="status active">نشط</span>
                    @else
                    <span class="status inactive">غير نشط</span>
                    @endif
                </td>

                <td>
                    @if($artist->is_featured)
                    <span class="status featured">مميز</span>
                    @else
                    <span style="color:#888;">—</span>
                    @endif
                </td>

                <td>
                    <div class="actions">

                        <a
                            href="{{ route('admin.artists.edit', $artist) }}"
                            class="action-btn edit-btn">
                            <i class="fas fa-edit"></i>
                            تعديل
                        </a>

                        <form
                            action="{{ route('admin.artists.destroy', $artist) }}"
                            method="POST"
                            onsubmit="return confirm('هل أنت متأكد من حذف هذا الفنان؟')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="action-btn delete-btn">
                                <i class="fas fa-trash"></i>
                                حذف
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination-wrapper">
        {{ $artists->links() }}
    </div>

    @else

    <div class="empty-state">
        <i class="fas fa-microphone-alt"></i>
        <h3>لا يوجد فنانون حتى الآن</h3>
        <p>ابدأ بإضافة الفنانين لإدارة بياناتهم من هنا.</p>
    </div>

    @endif

</div>

@endsection