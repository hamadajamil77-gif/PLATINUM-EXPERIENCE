@extends('admin.layouts.app')

@section('title', 'لوحة التحكم')
@section('page-title', 'نظرة عامة')

@section('styles')
<style>
    .dashboard-welcome {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        gap: 15px;
        flex-wrap: wrap
    }

    .welcome-title {
        font-size: 24px;
        font-weight: 900;
        color: #fff
    }

    .welcome-text {
        color: var(--muted);
        font-size: 12px;
        margin-top: 7px
    }

    .date-label {
        background: var(--card);
        border: 1px solid var(--border);
        padding: 11px 16px;
        border-radius: 10px;
        color: #c9c1d8;
        font-size: 12px
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 23px
    }

    .stat-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 21px;
        position: relative;
        overflow: hidden
    }

    .stat-card:after {
        content: '';
        position: absolute;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(168, 121, 255, .07);
        left: -30px;
        top: -35px
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(168, 121, 255, .13);
        color: var(--purple-light);
        font-size: 18px
    }

    .stat-label {
        color: var(--muted);
        font-size: 12px;
        margin-top: 19px
    }

    .stat-number {
        font-size: 27px;
        font-weight: 900;
        margin-top: 5px;
        color: #fff
    }

    .stat-change {
        color: #65d6a0;
        font-size: 11px;
        margin-top: 8px
    }

    .quick-title {
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 15px
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 24px
    }

    .quick-action {
        display: block;
        text-decoration: none;
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 19px 12px;
        text-align: center;
        transition: .2s;
        color: #fff
    }

    .quick-action:hover {
        border-color: var(--purple);
        transform: translateY(-3px);
        background: #211a31
    }

    .quick-action i {
        font-size: 22px;
        color: var(--purple-light);
        margin-bottom: 11px;
        display: block
    }

    .quick-action span {
        display: block;
        font-size: 12px;
        font-weight: 700
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: 20px;
        margin-bottom: 23px
    }

    .panel {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 22px;
        min-width: 0
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        gap: 10px
    }

    .panel-title {
        font-size: 15px;
        font-weight: 800;
        color: #fff
    }

    .panel-subtitle {
        font-size: 11px;
        color: var(--muted);
        margin-top: 5px
    }

    .chart-wrap {
        height: 250px;
        position: relative
    }

    .chart-wrap canvas {
        width: 100%;
        height: 100%
    }

    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 20px
    }

    .activity-item {
        display: flex;
        align-items: center;
        gap: 12px
    }

    .activity-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(168, 121, 255, .12);
        color: var(--purple-light)
    }

    .activity-info {
        flex: 1
    }

    .activity-info strong {
        font-size: 12px;
        display: block
    }

    .activity-info small {
        font-size: 10px;
        color: var(--muted)
    }

    .activity-value {
        font-size: 13px;
        font-weight: 800;
        color: #fff
    }

    .table-panel {
        margin-bottom: 22px
    }

    .table-scroll {
        overflow-x: auto
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px
    }

    th {
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
        text-align: right;
        padding: 13px 10px;
        border-bottom: 1px solid var(--border)
    }

    td {
        padding: 15px 10px;
        font-size: 12px;
        border-bottom: 1px solid var(--border)
    }

    tr:last-child td {
        border-bottom: 0
    }

    .empty-state {
        text-align: center;
        color: var(--muted);
        padding: 30px 15px;
        font-size: 12px
    }

    .empty-state i {
        font-size: 27px;
        color: var(--purple-light);
        margin-bottom: 10px
    }

    @media(max-width:1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }
    }

    @media(max-width:750px) {
        .dashboard-grid {
            grid-template-columns: 1fr
        }

        .quick-actions {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .welcome-title {
            font-size: 19px
        }
    }

    @media(max-width:420px) {
        .stats-grid {
            gap: 10px
        }

        .stat-card {
            padding: 14px
        }

        .stat-number {
            font-size: 22px
        }

        .panel {
            padding: 15px
        }
    }
</style>
@endsection

@section('content')

<div class="dashboard-welcome">
    <div>
        <div class="welcome-title">مرحباً بك في PLATINUM EXPERIENCE</div>
        <div class="welcome-text">إليك نظرة عامة على أداء المنصة وإدارتها.</div>
    </div>

    <div class="date-label">
        <i class="fa-regular fa-calendar"></i>
        {{ now()->format('Y-m-d') }}
    </div>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-calendar-days"></i></div>
        <div class="stat-label">إجمالي الفعاليات</div>
        <div class="stat-number">{{ number_format($stats['events']) }}</div>
        <div class="stat-change">بيانات فعلية من قاعدة البيانات</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-ticket"></i></div>
        <div class="stat-label">إجمالي التذاكر</div>
        <div class="stat-number">{{ number_format($stats['tickets']) }}</div>
        <div class="stat-change">بيانات فعلية من قاعدة البيانات</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-wallet"></i></div>
        <div class="stat-label">إجمالي الحجوزات</div>
        <div class="stat-number">{{ number_format($stats['bookings']) }}</div>
        <div class="stat-change">بيانات فعلية من قاعدة البيانات</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        <div class="stat-label">إجمالي المستخدمين</div>
        <div class="stat-number">{{ number_format($stats['users']) }}</div>
        <div class="stat-change">بيانات فعلية من قاعدة البيانات</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-city"></i></div>
        <div class="stat-label">إجمالي المدن</div>
        <div class="stat-number">{{ number_format($stats['cities']) }}</div>
        <div class="stat-change">بيانات فعلية من قاعدة البيانات</div>
    </div>

</div>

<div class="quick-title">الوصول السريع</div>

<div class="quick-actions">

    <a href="{{ route('admin.events.create') }}" class="quick-action">
        <i class="fa-solid fa-calendar-plus"></i>
        <span>إضافة فعالية</span>
    </a>

    <a href="{{ route('admin.cities.create') }}" class="quick-action">
        <i class="fa-solid fa-city"></i>
        <span>إضافة مدينة</span>
    </a>

    <a href="{{ route('admin.venues.create') }}" class="quick-action">
        <i class="fa-solid fa-building"></i>
        <span>إضافة مكان</span>
    </a>

    <a href="{{ route('admin.events.index') }}" class="quick-action">
        <i class="fa-solid fa-ticket"></i>
        <span>إدارة الفعاليات</span>
    </a>

</div>

<div class="dashboard-grid">

    <div class="panel">
        <div class="panel-header">
            <div>
                <div class="panel-title">تحليل المبيعات</div>
                <div class="panel-subtitle">رسم توضيحي تجريبي، وسيتم ربطه بالمدفوعات لاحقاً</div>
            </div>
        </div>

        <div class="chart-wrap">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <div class="panel-title">ملخص النظام</div>
                <div class="panel-subtitle">إحصائيات المنصة الحالية</div>
            </div>
        </div>

        <div class="activity-list">

            <div class="activity-item">
                <div class="activity-icon"><i class="fa-solid fa-calendar-days"></i></div>
                <div class="activity-info">
                    <strong>الفعاليات</strong>
                    <small>إجمالي الفعاليات المسجلة</small>
                </div>
                <div class="activity-value">{{ number_format($stats['events']) }}</div>
            </div>

            <div class="activity-item">
                <div class="activity-icon"><i class="fa-solid fa-ticket"></i></div>
                <div class="activity-info">
                    <strong>التذاكر</strong>
                    <small>إجمالي سجلات التذاكر</small>
                </div>
                <div class="activity-value">{{ number_format($stats['tickets']) }}</div>
            </div>

            <div class="activity-item">
                <div class="activity-icon"><i class="fa-solid fa-users"></i></div>
                <div class="activity-info">
                    <strong>المستخدمون</strong>
                    <small>إجمالي الحسابات</small>
                </div>
                <div class="activity-value">{{ number_format($stats['users']) }}</div>
            </div>

            <div class="activity-item">
                <div class="activity-icon"><i class="fa-solid fa-city"></i></div>
                <div class="activity-info">
                    <strong>المدن</strong>
                    <small>المدن المسجلة</small>
                </div>
                <div class="activity-value">{{ number_format($stats['cities']) }}</div>
            </div>

        </div>
    </div>

</div>

<div class="panel table-panel">
    <div class="panel-header">
        <div>
            <div class="panel-title">أحدث الحجوزات</div>
            <div class="panel-subtitle">سيتم ربط أحدث الحجوزات هنا في مرحلة إدارة الحجوزات</div>
        </div>
    </div>

    <div class="empty-state">
        <i class="fa-regular fa-calendar-xmark"></i>
        <p>لم يتم ربط أحدث الحجوزات بلوحة التحكم حتى الآن.</p>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('salesChart');

        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: ['مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر'],
                datasets: [{
                    label: 'مبيعات تجريبية',
                    data: [12000, 19000, 15000, 28000, 24000, 39000, 45000],
                    borderColor: '#b58aff',
                    backgroundColor: 'rgba(181,138,255,.12)',
                    fill: true,
                    tension: .4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#d6bdff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#9992aa',
                            font: {
                                family: 'Cairo'
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255,255,255,.05)'
                        },
                        ticks: {
                            color: '#9992aa',
                            font: {
                                family: 'Cairo'
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection