@extends('frontend.layouts.app')

@section('title', ($event->title_ar ?? $event->title_en ?? 'تفاصيل الفعالية') . ' | Platinum Experience')

@section('styles')
<style>
    :root {
        --bg: #0b0813;
        --panel: #171020;
        --panel2: #21152f;
        --purple: #a855f7;
        --purple2: #6d28d9;
        --text: #fff;
        --muted: #aaa2bd;
        --border: rgba(192, 132, 252, .16);
        --green: #38c98b;
        --radius: 18px;
    }

    * {
        box-sizing: border-box
    }

    html {
        scroll-behavior: smooth
    }

    body {
        font-family: 'Cairo', sans-serif;
        background: var(--bg);
        color: var(--text);
        overflow-x: hidden
    }

    body.en {
        font-family: 'Inter', sans-serif
    }

    a {
        color: inherit;
        text-decoration: none
    }

    button {
        font-family: inherit;
        cursor: pointer
    }

    img {
        max-width: 100%;
        display: block
    }

    .container {
        width: min(1200px, calc(100% - 40px));
        margin: auto
    }

    .event-header {
        height: 76px;
        background: rgba(11, 8, 19, .94);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 100;
        backdrop-filter: blur(18px)
    }

    .header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%
    }

    .logo {
        font-size: 26px;
        font-weight: 900;
        letter-spacing: -1px
    }

    .logo span {
        color: var(--purple)
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 22px
    }

    .back-link {
        font-size: 13px;
        font-weight: 700;
        color: var(--muted);
        transition: .2s
    }

    .back-link:hover {
        color: white
    }

    .back-link i {
        margin-left: 7px;
        color: var(--purple)
    }

    .language-btn {
        background: var(--panel2);
        border: 1px solid var(--border);
        color: white;
        border-radius: 9px;
        padding: 9px 16px;
        font-weight: 800;
        font-size: 12px
    }

    .hero {
        height: 510px;
        position: relative;
        display: flex;
        align-items: end;
        background-position: center;
        background-size: cover;
        overflow: hidden
    }

    .hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(0deg, #0b0813 0%, rgba(11, 8, 19, .65) 34%, rgba(11, 8, 19, .08) 100%), linear-gradient(90deg, rgba(11, 8, 19, .1), rgba(11, 8, 19, .35))
    }

    .hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        padding-bottom: 45px
    }

    .category-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(168, 85, 247, .2);
        border: 1px solid rgba(192, 132, 252, .4);
        color: #e4c8ff;
        padding: 7px 16px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 17px;
        backdrop-filter: blur(10px)
    }

    .hero h1 {
        font-size: clamp(30px, 5vw, 49px);
        font-weight: 900;
        max-width: 800px;
        line-height: 1.5;
        margin-bottom: 22px
    }

    .hero-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 25px
    }

    .hero-meta span {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #e5e0ed;
        font-size: 13px;
        font-weight: 600
    }

    .hero-meta i {
        color: var(--purple);
        font-size: 16px
    }

    .breadcrumb {
        padding: 24px 0;
        color: var(--muted);
        font-size: 12px
    }

    .breadcrumb a {
        color: var(--purple)
    }

    .breadcrumb i {
        margin: 0 10px;
        font-size: 10px;
        color: #756a85
    }

    .main-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 355px;
        gap: 28px;
        align-items: start;
        padding-bottom: 70px
    }

    .content-column {
        min-width: 0
    }

    .section-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 28px;
        margin-bottom: 20px
    }

    .section-title {
        font-size: 21px;
        font-weight: 900;
        margin-bottom: 20px
    }

    .section-title::after {
        content: "";
        display: block;
        width: 38px;
        height: 3px;
        background: var(--purple);
        border-radius: 5px;
        margin-top: 10px
    }

    .description {
        color: var(--muted);
        font-size: 14px;
        line-height: 2.2;
        white-space: pre-line
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 17px;
        background: var(--panel2);
        border: 1px solid var(--border);
        border-radius: 13px;
        transition: .25s;
        min-width: 0
    }

    .info-item:hover {
        border-color: rgba(168, 85, 247, .5);
        transform: translateY(-3px)
    }

    .info-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        background: rgba(168, 85, 247, .14);
        color: var(--purple);
        border-radius: 12px;
        font-size: 17px
    }

    .info-item small {
        display: block;
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 4px
    }

    .info-item strong {
        display: block;
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere
    }

    .location-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: var(--panel2);
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 19px
    }

    .location-details {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0
    }

    .location-details>i {
        color: var(--purple);
        font-size: 23px
    }

    .location-details strong {
        display: block;
        font-size: 14px
    }

    .location-details small {
        display: block;
        color: var(--muted);
        font-size: 11px;
        margin-top: 4px
    }

    .map-link {
        color: #d6b4ff;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap
    }

    .booking-sidebar {
        position: sticky;
        top: 98px;
        align-self: start
    }

    .booking-card {
        background: linear-gradient(145deg, #21152f, #140e1e);
        border: 1px solid rgba(168, 85, 247, .4);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(0, 0, 0, .3);
        position: relative
    }

    .booking-card::before {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, var(--purple2), #d8b4fe, var(--purple))
    }

    .booking-top {
        padding: 25px
    }

    .booking-top-label {
        color: var(--muted);
        font-size: 12px;
        font-weight: 700
    }

    .price {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin: 8px 0 5px
    }

    .price strong {
        font-size: 34px;
        font-weight: 900;
        color: white
    }

    .price small {
        color: var(--muted);
        font-size: 12px
    }

    .availability {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--green);
        font-size: 12px;
        font-weight: 700;
        margin: 16px 0
    }

    .book-btn {
        width: 100%;
        border: 0;
        border-radius: 11px;
        padding: 16px;
        background: linear-gradient(100deg, var(--purple2), var(--purple));
        color: white;
        font-size: 14px;
        font-weight: 900;
        box-shadow: 0 7px 25px rgba(109, 40, 217, .28);
        transition: .25s
    }

    .book-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(168, 85, 247, .35);
        filter: brightness(1.12)
    }

    .book-btn i {
        margin-right: 8px
    }

    .booking-note {
        text-align: center;
        color: var(--muted);
        font-size: 11px;
        margin-top: 13px
    }

    .booking-features {
        border-top: 1px solid var(--border);
        padding: 19px 24px;
        display: grid;
        gap: 14px
    }

    .booking-features div {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #c5bbd4;
        font-size: 12px
    }

    .booking-features i {
        color: var(--green)
    }

    .booking-mini-title {
        border-top: 1px solid var(--border);
        padding: 16px 24px;
        color: #d7c4f1;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 9px
    }

    .booking-mini-title i {
        color: var(--purple)
    }

    .tickets-section {
        display: none
    }

    .tickets-section.active {
        display: block;
        animation: fadeUp .35s ease
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(15px)
        }

        to {
            opacity: 1;
            transform: translateY(0)
        }
    }

    .ticket-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 17px;
        margin-bottom: 12px;
        border: 1px solid var(--border);
        background: var(--panel2);
        border-radius: 13px;
        cursor: pointer;
        transition: .2s
    }

    .ticket-option:has(input:checked) {
        border-color: var(--purple);
        background: rgba(168, 85, 247, .1)
    }

    .ticket-option input {
        accent-color: var(--purple)
    }

    .ticket-option strong {
        display: block;
        font-size: 13px
    }

    .ticket-option small {
        color: var(--muted);
        font-size: 11px
    }

    .ticket-price {
        color: #d9baff;
        font-weight: 900;
        white-space: nowrap
    }

    .quantity-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 22px 0
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 15px
    }

    .quantity-controls button {
        width: 34px;
        height: 34px;
        background: var(--panel2);
        color: white;
        border: 1px solid var(--border);
        border-radius: 9px
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 18px 0;
        border-top: 1px solid var(--border);
        font-weight: 900
    }

    .related-section {
        padding-bottom: 80px
    }

    .related-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 24px
    }

    .related-heading h2 {
        font-size: 25px;
        font-weight: 900
    }

    .related-heading p {
        color: var(--muted);
        font-size: 12px;
        margin-top: 5px
    }

    .slider-controls {
        display: flex;
        gap: 9px
    }

    .slider-controls button {
        width: 39px;
        height: 39px;
        border: 1px solid var(--border);
        background: var(--panel);
        color: white;
        border-radius: 10px;
        transition: .2s
    }

    .slider-controls button:hover:not(:disabled) {
        background: var(--purple2);
        border-color: var(--purple)
    }

    .slider-controls button:disabled {
        opacity: .35;
        cursor: not-allowed
    }

    .related-viewport {
        width: 100%;
        overflow: hidden;
        direction: ltr;
        cursor: grab;
        user-select: none;
        -webkit-user-select: none;
        touch-action: pan-y;
        border-radius: 16px
    }

    .related-viewport.dragging {
        cursor: grabbing
    }

    .related-track {
        display: flex;
        flex-direction: row;
        direction: ltr;
        gap: 20px;
        transition: transform .55s cubic-bezier(.22, 1, .36, 1);
        will-change: transform
    }

    .related-page {
        flex: 0 0 100%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 14px;
        direction: rtl
    }

    .related-card {
        width: 100%;
        min-width: 0;
        min-height: 145px;
        display: flex;
        flex-direction: row;
        align-items: stretch;
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 15px;
        overflow: hidden;
        transition: .25s;
        direction: rtl
    }

    .related-card:hover {
        transform: translateY(-3px);
        border-color: rgba(168, 85, 247, .55);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .25)
    }

    .related-image {
        width: 190px;
        min-width: 190px;
        height: 145px;
        position: relative;
        overflow: hidden
    }

    .related-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        pointer-events: none;
        transition: .4s
    }

    .related-card:hover .related-image img {
        transform: scale(1.06)
    }

    .related-category {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(11, 8, 19, .85);
        border: 1px solid var(--border);
        color: #e0c6ff;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 10px;
        font-weight: 800
    }

    .related-info {
        flex: 1;
        min-width: 0;
        padding: 15px 19px;
        display: flex;
        flex-direction: column;
        justify-content: center
    }

    .related-info h3 {
        font-size: 16px;
        font-weight: 900;
        margin-bottom: 10px;
        line-height: 1.7
    }

    .related-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 17px;
        color: var(--muted);
        font-size: 11px
    }

    .related-meta span {
        display: flex;
        align-items: center;
        gap: 6px;
        line-height: 1.7
    }

    .related-meta i {
        color: var(--purple);
        flex-shrink: 0
    }

    .related-bottom {
        border-top: 1px solid var(--border);
        padding-top: 10px;
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between
    }

    .related-price {
        font-size: 15px;
        font-weight: 900;
        color: #fff
    }

    .related-price small {
        color: var(--muted);
        font-size: 10px;
        font-weight: 500
    }

    .related-arrow {
        width: 32px;
        height: 32px;
        display: grid;
        place-items: center;
        background: rgba(168, 85, 247, .15);
        color: #d9baff;
        border-radius: 9px
    }

    .slider-dots {
        display: flex;
        justify-content: center;
        gap: 7px;
        margin-top: 22px
    }

    .slider-dot {
        width: 7px;
        height: 7px;
        border: 0;
        border-radius: 20px;
        background: #443451;
        transition: .25s
    }

    .slider-dot.active {
        width: 24px;
        background: var(--purple)
    }

    .event-gallery {
        position: relative;
        margin-bottom: 20px;
        border-radius: 18px;
        overflow: hidden;
        background: #171020;
        border: 1px solid var(--border)
    }

    .event-gallery-main {
        height: 390px;
        position: relative
    }

    .event-gallery-main img {
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    .gallery-control {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border: 1px solid rgba(255, 255, 255, .25);
        border-radius: 50%;
        background: rgba(11, 8, 19, .7);
        color: white;
        z-index: 2
    }

    .gallery-prev {
        right: 15px
    }

    .gallery-next {
        left: 15px
    }

    .gallery-count {
        position: absolute;
        bottom: 15px;
        left: 15px;
        background: rgba(11, 8, 19, .75);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px
    }

    .gallery-thumbs {
        display: flex;
        gap: 9px;
        padding: 12px;
        overflow-x: auto
    }

    .gallery-thumb {
        width: 82px;
        height: 58px;
        flex: 0 0 auto;
        border: 2px solid transparent;
        border-radius: 8px;
        overflow: hidden;
        padding: 0;
        background: none
    }

    .gallery-thumb.active {
        border-color: var(--purple)
    }

    .gallery-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    body.en .hero-meta,
    body.en .info-item,
    body.en .location-details,
    body.en .booking-features div {
        direction: ltr
    }

    body.en .back-link i {
        margin-left: 0;
        margin-right: 7px
    }

    body.en .book-btn i {
        margin-right: 0;
        margin-left: 8px
    }

    body.en .related-page,
    body.en .related-card {
        direction: ltr
    }

    body.en .related-category {
        right: auto;
        left: 10px
    }

    @media(max-width:950px) {
        .main-layout {
            grid-template-columns: minmax(0, 1fr) 310px;
            gap: 18px
        }

        .related-image {
            width: 165px;
            min-width: 165px
        }
    }

    @media(max-width:760px) {
        .main-layout {
            grid-template-columns: 1fr
        }

        .booking-sidebar {
            position: static;
            grid-row: 1
        }

        .hero {
            height: 430px
        }
    }

    @media(max-width:600px) {
        .container {
            width: calc(100% - 28px)
        }

        .event-header {
            height: 65px
        }

        .logo {
            font-size: 21px
        }

        .header-actions {
            gap: 12px
        }

        .back-link {
            font-size: 11px
        }

        .language-btn {
            padding: 7px 11px
        }

        .hero {
            height: 370px
        }

        .hero-content {
            padding-bottom: 28px
        }

        .hero h1 {
            font-size: 29px
        }

        .hero-meta {
            gap: 13px
        }

        .hero-meta span {
            font-size: 11px
        }

        .section-card {
            padding: 19px
        }

        .section-title {
            font-size: 18px
        }

        .info-grid {
            grid-template-columns: 1fr
        }

        .location-box {
            align-items: flex-start;
            flex-direction: column
        }

        .booking-top {
            padding: 20px
        }

        .related-heading h2 {
            font-size: 20px
        }

        .related-heading p {
            font-size: 10px
        }

        .related-card {
            min-height: 125px
        }

        .related-image {
            width: 115px;
            min-width: 115px;
            height: 125px
        }

        .related-info {
            padding: 10px 12px
        }

        .related-info h3 {
            font-size: 13px;
            margin-bottom: 7px
        }

        .related-meta {
            display: grid;
            gap: 5px;
            font-size: 10px
        }

        .related-bottom {
            margin-top: 7px;
            padding-top: 7px
        }

        .related-price {
            font-size: 13px
        }

        .slider-controls button {
            width: 34px;
            height: 34px
        }

        .event-gallery-main {
            height: 240px
        }
    }

    /* HERO PROFESSIONAL SLIDER */

    .hero {
        height: 550px;
        position: relative;
        overflow: hidden;
        isolation: isolate;
        background: #0b0813;
    }

    .hero-slides {
        position: absolute;
        inset: 0;
        z-index: -2;
    }

    .hero-slide {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        opacity: 0;
        transform: scale(1.08);
        transition: opacity 1.2s ease, transform 5s ease;
    }

    .hero-slide.active {
        opacity: 1;
        transform: scale(1);
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        z-index: -1;
        background:
            linear-gradient(0deg, #0b0813 0%, rgba(11, 8, 19, .65) 35%, rgba(11, 8, 19, .08) 100%),
            linear-gradient(90deg, rgba(11, 8, 19, .15), rgba(11, 8, 19, .3));
    }

    .hero-content {
        position: relative;
        z-index: 2;
        padding-bottom: 65px;
    }

    /* ARROWS */

    .hero-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .25);
        background: rgba(20, 12, 31, .65);
        color: #fff;
        font-size: 15px;
        display: grid;
        place-items: center;
        z-index: 5;
        backdrop-filter: blur(12px);
        transition: .3s;
    }

    .hero-arrow:hover {
        background: #a855f7;
        border-color: #a855f7;
        transform: translateY(-50%) scale(1.1);
    }

    .hero-prev {
        right: 30px;
    }

    .hero-next {
        left: 30px;
    }

    /* DOTS */

    .hero-slider-bottom {
        position: absolute;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        align-items: center;
        gap: 18px;
        z-index: 5;
    }

    .hero-dots {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .hero-dot {
        width: 8px;
        height: 8px;
        padding: 0;
        border: 0;
        border-radius: 20px;
        background: rgba(255, 255, 255, .45);
        transition: .35s;
        cursor: pointer;
    }

    .hero-dot.active {
        width: 28px;
        background: #a855f7;
        box-shadow: 0 0 12px rgba(168, 85, 247, .7);
    }

    .hero-counter {
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        direction: ltr;
        background: rgba(15, 10, 25, .55);
        padding: 7px 11px;
        border-radius: 20px;
        backdrop-filter: blur(8px);
    }

    @media(max-width:600px) {
        .hero {
            height: 430px;
        }

        .hero-arrow {
            width: 38px;
            height: 38px;
            font-size: 12px;
        }

        .hero-prev {
            right: 12px;
        }

        .hero-next {
            left: 12px;
        }

        .hero-slider-bottom {
            bottom: 20px;
        }

        .hero-content {
            padding-bottom: 65px;
        }
    }

    /* ABOUT EVENT */

    .about-event {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at top left, rgba(168, 85, 247, .10), transparent 40%),
            #171020;
    }

    .about-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .about-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #c084fc;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 9px;
    }

    .about-label i {
        color: #a855f7;
    }

    .about-header .section-title {
        margin-bottom: 0;
    }

    .about-decoration {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        border-radius: 17px;
        background: linear-gradient(145deg, #6d28d9, #a855f7);
        color: white;
        font-size: 23px;
        box-shadow: 0 8px 25px rgba(168, 85, 247, .25);
    }

    .about-event .description {
        font-size: 14px;
        line-height: 2.3;
        color: #c4b9d3;
        overflow-wrap: anywhere;
    }

    .about-footer {
        margin-top: 22px;
        padding-top: 16px;
        border-top: 1px solid rgba(192, 132, 252, .13);
        display: flex;
        align-items: center;
        gap: 8px;
        color: #c084fc;
        font-size: 12px;
        font-weight: 800;
    }

    .about-footer i {
        color: #fbbf24;
    }

    @media(max-width:600px) {
        .about-decoration {
            width: 45px;
            height: 45px;
            font-size: 19px;
        }

        .about-event .description {
            font-size: 13px;
        }
    }
</style>
@endsection

@section('content')
@php
$titleAr = $event->title_ar ?? $event->name_ar ?? '';
$titleEn = $event->title_en ?? $event->name_en ?? $titleAr;
$descriptionAr = $event->description_ar ?? $event->description ?? '';
$descriptionEn = $event->description_en ?? $descriptionAr;

$cityAr = $event->city->name_ar ?? '';
$cityEn = $event->city->name_en ?? $cityAr;
$venueAr = $event->venue->name_ar ?? '';
$venueEn = $event->venue->name_en ?? $venueAr;
$addressAr = $event->venue->address_ar ?? $event->venue->address ?? '';
$addressEn = $event->venue->address_en ?? $addressAr;

$genres = $event->genres ?? collect();
$categoryAr = $genres->pluck('name_ar')->filter()->implode('، ');
$categoryEn = $genres->pluck('name_en')->filter()->implode(', ');
$categoryAr = $categoryAr ?: 'فعاليات';
$categoryEn = $categoryEn ?: $categoryAr;

$startAt = $event->start_at ? \Illuminate\Support\Carbon::parse($event->start_at) : null;
$dateAr = $startAt ? $startAt->translatedFormat('d F Y') : '';
$dateEn = $startAt ? $startAt->format('F d, Y') : '';
$timeAr = $startAt ? $startAt->format('h:i A') : '';
$timeEn = $startAt ? $startAt->format('h:i A') : '';

$ticketTypes = $event->ticketTypes ?? collect();
$images = $event->images ?? collect();
$primaryImage = $images->firstWhere('is_primary', true) ?? $images->first();
$cover = $primaryImage?->image
? asset('storage/' . $primaryImage->image)
: ($event->cover_image ? asset('storage/' . $event->cover_image) : asset('front/assets/img/event-placeholder.jpg'));

$galleryImages = $images->map(fn($image) => [
'url' => asset('storage/' . $image->image),
'altAr' => $image->alt_ar ?: $titleAr,
'altEn' => $image->alt_en ?: $titleEn,
])->values();

if ($galleryImages->isEmpty()) {
$galleryImages = collect([['url' => $cover, 'altAr' => $titleAr, 'altEn' => $titleEn]]);
}

$minPrice = $ticketTypes->min('price') ?? 0;
$currency = $ticketTypes->first()?->currency ?? 'AED';
$mapQuery = trim($venueAr . ', ' . $cityAr);
@endphp



<section class="hero" id="hero">

    <div class="hero-slides">
        @foreach($galleryImages as $index => $image)
        <div class="hero-slide {{ $index === 0 ? 'active' : '' }}"
            style="background-image:url('{{ $image['url'] }}')">
        </div>
        @endforeach
    </div>

    <div class="hero-overlay"></div>

    <div class="container hero-content">

        <span class="category-badge"
            id="eventCategory"
            data-ar="{{ $categoryAr }}"
            data-en="{{ $categoryEn }}">
            {{ $categoryAr }}
        </span>

        <h1 id="eventTitle"
            data-ar="{{ $titleAr }}"
            data-en="{{ $titleEn }}">
            {{ $titleAr }}
        </h1>

        <div class="hero-meta">
            <span>
                <i class="fa-regular fa-calendar"></i>
                <span id="eventDate" data-ar="{{ $dateAr }}" data-en="{{ $dateEn }}">{{ $dateAr }}</span>
            </span>

            <span>
                <i class="fa-solid fa-location-dot"></i>
                <span id="eventCity" data-ar="{{ $cityAr }}" data-en="{{ $cityEn }}">{{ $cityAr }}</span>
            </span>

            <span>
                <i class="fa-solid fa-globe"></i>
                <span id="eventCountry" data-ar="" data-en=""></span>
            </span>

            <span>
                <i class="fa-regular fa-clock"></i>
                <span id="eventTime" data-ar="{{ $timeAr }}" data-en="{{ $timeEn }}">{{ $timeAr }}</span>
            </span>
        </div>

    </div>

    @if($galleryImages->count() > 1)

    <button class="hero-arrow hero-prev"
        type="button"
        onclick="changeHeroSlide(-1)"
        aria-label="Previous image">
        <i class="fa-solid fa-chevron-right"></i>
    </button>

    <button class="hero-arrow hero-next"
        type="button"
        onclick="changeHeroSlide(1)"
        aria-label="Next image">
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <div class="hero-slider-bottom">

        <div class="hero-dots" id="heroDots">
            @foreach($galleryImages as $index => $image)
            <button type="button"
                class="hero-dot {{ $index === 0 ? 'active' : '' }}"
                onclick="goToHeroSlide({{ $index }})"
                aria-label="Go to image {{ $index + 1 }}">
            </button>
            @endforeach
        </div>

        <span class="hero-counter" id="heroCounter">
            01 / {{ str_pad($galleryImages->count(), 2, '0', STR_PAD_LEFT) }}
        </span>

    </div>

    @endif

</section>

<div class="container">
    <div class="breadcrumb">
        <a href="{{ route('home') }}" data-ar="الرئيسية" data-en="Home">الرئيسية</a>
        <i class="fa-solid fa-chevron-left"></i>
        <a href="{{ route('home') }}#events" data-ar="الفعاليات" data-en="Events">الفعاليات</a>
        <i class="fa-solid fa-chevron-left"></i>
        <span id="breadcrumbTitle">{{ $titleAr }}</span>
    </div>

    <main class="main-layout">
        <div class="content-column">

            <!-- <section class="event-gallery">
                <div class="event-gallery-main">
                    <img id="galleryMainImage" src="{{ $galleryImages[0]['url'] }}" alt="{{ $galleryImages[0]['altAr'] }}">
                    @if($galleryImages->count() > 1)
                    <button class="gallery-control gallery-prev" type="button" onclick="changeGallery(-1)" aria-label="Previous image"><i class="fa-solid fa-chevron-right"></i></button>
                    <button class="gallery-control gallery-next" type="button" onclick="changeGallery(1)" aria-label="Next image"><i class="fa-solid fa-chevron-left"></i></button>
                    @endif
                    <span class="gallery-count" id="galleryCount">1 / {{ $galleryImages->count() }}</span>
                </div>
                @if($galleryImages->count() > 1)
                <div class="gallery-thumbs">
                    @foreach($galleryImages as $index => $image)
                    <button type="button" class="gallery-thumb {{ $index === 0 ? 'active' : '' }}" onclick="showGalleryImage({{ $index }})">
                        <img src="{{ $image['url'] }}" alt="{{ $image['altAr'] }}">
                    </button>
                    @endforeach
                </div>
                @endif
            </section> -->

            <section class="section-card about-event">

                <div class="about-header">
                    <div>
                        <span class="about-label">
                            <i class="fa-solid fa-sparkles"></i>
                            <span data-ar="اكتشف التجربة" data-en="DISCOVER THE EXPERIENCE">اكتشف التجربة</span>
                        </span>

                        <h2 class="section-title"
                            data-ar="عن الفعالية"
                            data-en="About the event">
                            عن الفعالية
                        </h2>
                    </div>

                    <div class="about-decoration">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                </div>

                @php
                $descriptionAr = $event->description_ar ?: 'اكتشف تجربة استثنائية واستمتع بأجواء لا تُنسى. عِش أجواء الفعاليات المميزة واحجز تذكرتك الآن.';
                $descriptionEn = $event->description_en ?: 'Discover an exceptional experience and enjoy unforgettable moments. Explore amazing events and book your tickets now.';
                @endphp

                <p class="description" id="eventDescription"
                    data-ar="{{ $descriptionAr }}"
                    data-en="{{ $descriptionEn }}">
                    {{ $descriptionAr }}
                </p>
                <div class="about-footer">
                    <span>
                        <i class="fa-solid fa-star"></i>
                        <span data-ar="تجربة Platinum المميزة" data-en="Platinum experience">تجربة Platinum المميزة</span>
                    </span>
                </div>

            </section>

            <section class="section-card">
                <h2 class="section-title" data-ar="معلومات الفعالية" data-en="Event information">معلومات الفعالية</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-regular fa-calendar"></i></div>
                        <div><small data-ar="التاريخ" data-en="Date">التاريخ</small><strong id="infoDate" data-ar="{{ $dateAr }}" data-en="{{ $dateEn }}">{{ $dateAr }}</strong></div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-regular fa-clock"></i></div>
                        <div><small data-ar="الوقت" data-en="Time">الوقت</small><strong id="infoTime" data-ar="{{ $timeAr }}" data-en="{{ $timeEn }}">{{ $timeAr }}</strong></div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-city"></i></div>
                        <div><small data-ar="المدينة" data-en="City">المدينة</small><strong id="infoCity" data-ar="{{ $cityAr }}" data-en="{{ $cityEn }}">{{ $cityAr }}</strong></div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-flag"></i></div>
                        <div><small data-ar="الدولة" data-en="Country">الدولة</small><strong id="infoCountry" data-ar="" data-en=""></strong></div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-ticket"></i></div>
                        <div><small data-ar="التصنيف" data-en="Category">التصنيف</small><strong id="infoCategory" data-ar="{{ $categoryAr }}" data-en="{{ $categoryEn }}">{{ $categoryAr }}</strong></div>
                    </div>
                </div>
            </section>

            <section class="section-card">
                <h2 class="section-title" data-ar="موقع الفعالية" data-en="Event location">موقع الفعالية</h2>
                <div class="location-box">
                    <div class="location-details">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <div><strong id="eventVenue" data-ar="{{ $venueAr }}" data-en="{{ $venueEn }}">{{ $venueAr }}</strong><small id="eventAddress" data-ar="{{ $addressAr }}" data-en="{{ $addressEn }}">{{ $addressAr }}</small></div>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($mapQuery) }}" target="_blank" rel="noopener" class="map-link">
                        <span data-ar="عرض الخريطة" data-en="View map">عرض الخريطة</span>
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
            </section>

            <section class="section-card tickets-section" id="ticketsSection">
                <h2 class="section-title" data-ar="اختر تذاكرك" data-en="Choose your tickets">اختر تذاكرك</h2>

                <div id="ticketOptions">
                    @forelse($ticketTypes as $index => $ticket)
                    <label class="ticket-option">
                        <div style="display:flex;align-items:center;gap:12px">
                            <input type="radio" name="ticket" value="{{ $ticket->id }}"
                                data-price="{{ $ticket->price }}"
                                {{ $index === 0 ? 'checked' : '' }}
                                onchange="selectTicket(this)">
                            <div>
                                <strong data-ar="{{ $ticket->name_ar }}" data-en="{{ $ticket->name_en }}">{{ $ticket->name_ar }}</strong>
                                <small data-ar="{{ $ticket->description_ar ?? '' }}" data-en="{{ $ticket->description_en ?? '' }}">{{ $ticket->description_ar ?? 'تذكرة دخول للفعالية' }}</small>
                            </div>
                        </div>
                        <span class="ticket-price">{{ number_format($ticket->price, 2) }} {{ $ticket->currency ?? $currency }}</span>
                    </label>
                    @empty
                    <p class="description">لا توجد تذاكر متاحة حالياً.</p>
                    @endforelse
                </div>

                <div class="quantity-row">
                    <strong data-ar="عدد التذاكر" data-en="Ticket quantity">عدد التذاكر</strong>
                    <div class="quantity-controls">
                        <button type="button" onclick="changeQuantity(-1)">−</button>
                        <strong id="quantity">1</strong>
                        <button type="button" onclick="changeQuantity(1)">+</button>
                    </div>
                </div>
                <div class="total-row">
                    <span data-ar="الإجمالي" data-en="Total">الإجمالي</span>
                    <span id="totalPrice">—</span>
                </div>
                <a href="{{ route('booking.show', $event->id) }}" class="book-btn">
                    <span data-ar="متابعة الحجز" data-en="Continue booking">
                        متابعة الحجز
                    </span>
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </section>
        </div>

        <aside class="booking-sidebar">
            <div class="booking-card">
                <div class="booking-top">
                    <span class="booking-top-label" data-ar="التذاكر تبدأ من" data-en="Tickets starting from">التذاكر تبدأ من</span>
                    <div class="price">
                        <strong id="startingPrice">{{ number_format($minPrice, 2) }}</strong>
                        <small>{{ $currency }} <span data-ar="/ للشخص" data-en="/ person">/ للشخص</span></small>
                    </div>
                    <div class="availability">
                        <i class="fa-solid fa-circle-check"></i>
                        <span data-ar="التذاكر متاحة للحجز" data-en="Tickets available">التذاكر متاحة للحجز</span>
                    </div>
                    <a href="{{ route('booking.show', $event->id) }}" class="book-btn">
                        <span data-ar="احجز الآن" data-en="Book now">
                            <i class="fa-solid fa-arrow-left"></i>

                            احجز الآن
                        </span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>

                    <p class="booking-note" data-ar="اختر تذكرتك واستمتع بالتجربة" data-en="Choose your ticket and enjoy the experience">اختر تذكرتك واستمتع بالتجربة</p>
                </div>
                <div class="booking-features">
                    <div><i class="fa-solid fa-check-circle"></i><span data-ar="تأكيد الحجز" data-en="Booking confirmation">تأكيد الحجز</span></div>
                    <div><i class="fa-solid fa-shield-halved"></i><span data-ar="تجربة حجز سهلة" data-en="Easy booking experience">تجربة حجز سهلة</span></div>
                    <div><i class="fa-solid fa-headset"></i><span data-ar="دعم العملاء" data-en="Customer support">دعم العملاء</span></div>
                </div>
                <div class="booking-mini-title"><i class="fa-solid fa-bolt"></i><span data-ar="لا تفوّت هذه التجربة" data-en="Don't miss this experience">لا تفوّت هذه التجربة</span></div>
            </div>
        </aside>
    </main>

    @if($relatedEvents->isNotEmpty())
    <section class="related-section">
        <div class="related-heading">
            <div>
                <h2 data-ar="قد تعجبك أيضاً" data-en="You may also like">قد تعجبك أيضاً</h2>
                <p data-ar="اكتشف المزيد من الفعاليات والتجارب المميزة" data-en="Discover more amazing events and experiences">اكتشف المزيد من الفعاليات والتجارب المميزة</p>
            </div>
            <div class="slider-controls">
                <button type="button" id="sliderNext" aria-label="Next"><i class="fa-solid fa-chevron-left"></i></button>
                <button type="button" id="sliderPrev" aria-label="Previous"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>

        <div class="related-viewport" id="relatedViewport">
            <div class="related-track" id="relatedTrack">
                @foreach($relatedEvents->chunk(3) as $page)
                <div class="related-page">
                    @foreach($page as $related)
                    @php
                    $relatedTitleAr = $related->title_ar ?? $related->name_ar ?? '';
                    $relatedTitleEn = $related->title_en ?? $related->name_en ?? $relatedTitleAr;
                    $relatedCityAr = $related->city->name_ar ?? '';
                    $relatedCityEn = $related->city->name_en ?? $relatedCityAr;
                    $relatedDate = $related->start_at ? \Illuminate\Support\Carbon::parse($related->start_at) : null;
                    $relatedPrice = $related->ticketTypes->min('price') ?? 0;
                    $relatedImage = $related->images->firstWhere('is_primary', true) ?? $related->images->first();
                    $relatedImageUrl = $relatedImage?->image
                    ? asset('storage/' . $relatedImage->image)
                    : ($related->cover_image ? asset('storage/' . $related->cover_image) : $cover);
                    $relatedCategoryAr = $related->genres->pluck('name_ar')->filter()->implode('، ') ?: 'فعاليات';
                    $relatedCategoryEn = $related->genres->pluck('name_en')->filter()->implode(', ') ?: $relatedCategoryAr;
                    @endphp
                    <a href="{{ route('events.show', $related->id) }}" class="related-card">
                        <div class="related-image">
                            <img src="{{ $relatedImageUrl }}" alt="{{ $relatedTitleAr }}" draggable="false">
                            <span class="related-category" data-ar="{{ $relatedCategoryAr }}" data-en="{{ $relatedCategoryEn }}">{{ $relatedCategoryAr }}</span>
                        </div>
                        <div class="related-info">
                            <h3 data-ar="{{ $relatedTitleAr }}" data-en="{{ $relatedTitleEn }}">{{ $relatedTitleAr }}</h3>
                            <div class="related-meta">
                                <span><i class="fa-regular fa-calendar"></i><span data-ar="{{ $relatedDate?->translatedFormat('d F Y') }}" data-en="{{ $relatedDate?->format('F d, Y') }}">{{ $relatedDate?->translatedFormat('d F Y') }}</span></span>
                                <span><i class="fa-solid fa-location-dot"></i><span data-ar="{{ $relatedCityAr }}" data-en="{{ $relatedCityEn }}">{{ $relatedCityAr }}</span></span>
                            </div>
                            <div class="related-bottom">
                                <div class="related-price">
                                    {{ number_format($relatedPrice, 2) }} {{ $currency }}
                                    <small data-ar="يبدأ من" data-en="From">يبدأ من</small>
                                </div>
                                <span class="related-arrow"><i class="fa-solid fa-arrow-left"></i></span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
        <div class="slider-dots" id="sliderDots"></div>
    </section>
    @endif
</div>
@endsection

@section('scripts')
<script>
    const galleryImages = @json($galleryImages);
    let galleryIndex = 0;
    let currentLanguage = 'ar';
    let quantity = 1;

    function showGalleryImage(index) {
        if (!galleryImages.length) return;
        galleryIndex = (index + galleryImages.length) % galleryImages.length;
        const image = galleryImages[galleryIndex];
        const main = document.getElementById('galleryMainImage');
        main.src = image.url;
        main.alt = currentLanguage === 'ar' ? image.altAr : image.altEn;
        document.getElementById('galleryCount').textContent = `${galleryIndex + 1} / ${galleryImages.length}`;
        document.querySelectorAll('.gallery-thumb').forEach((thumb, i) => {
            thumb.classList.toggle('active', i === galleryIndex);
        });
    }

    function changeGallery(direction) {
        showGalleryImage(galleryIndex + direction);
    }

    function formatPrice(value) {
        return new Intl.NumberFormat(currentLanguage === 'ar' ? 'ar' : 'en', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(value) + ' {{ $currency }}';
    }

    function getSelectedTicket() {
        return document.querySelector('input[name="ticket"]:checked');
    }

    function selectTicket() {
        updateTotal();
    }

    function changeQuantity(amount) {
        quantity = Math.max(1, Math.min(10, quantity + amount));
        document.getElementById('quantity').textContent = quantity;
        updateTotal();
    }

    function updateTotal() {
        const ticket = getSelectedTicket();
        if (!ticket) {
            document.getElementById('totalPrice').textContent = '—';
            return;
        }
        const price = Number(ticket.dataset.price);
        document.getElementById('totalPrice').textContent = formatPrice(price * quantity);
    }

    function showTickets() {
        const section = document.getElementById('ticketsSection');
        section.classList.add('active');
        setTimeout(() => section.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        }), 80);
    }

    function continueBooking() {
        const ticket = getSelectedTicket();
        if (!ticket) {
            alert(currentLanguage === 'ar' ? 'لا توجد تذاكر متاحة حالياً.' : 'No tickets are currently available.');
            return;
        }

        // هنا يتم ربط زر المتابعة بمسار إنشاء الحجز عند تجهيز نظام الحجوزات.
        alert(currentLanguage === 'ar' ?
            'تم اختيار التذكرة. سيتم ربط إتمام الحجز بنظام الحجوزات.' :
            'Ticket selected. Checkout will be connected to the booking system.');
    }

    function toggleLanguage() {
        currentLanguage = currentLanguage === 'ar' ? 'en' : 'ar';
        document.documentElement.lang = currentLanguage;
        document.documentElement.dir = currentLanguage === 'ar' ? 'rtl' : 'ltr';
        document.body.classList.toggle('en', currentLanguage === 'en');

        document.querySelector('.language-btn').textContent = currentLanguage === 'ar' ? 'EN' : 'AR';

        document.querySelectorAll('[data-ar]').forEach(element => {
            const value = element.dataset[currentLanguage];
            if (value !== undefined && value !== '') {
                element.textContent = value;
            }
        });

        document.getElementById('galleryMainImage').alt =
            currentLanguage === 'ar' ? galleryImages[galleryIndex].altAr : galleryImages[galleryIndex].altEn;

        updateTotal();
        updateSlider();
    }

    /* RELATED SLIDER */
    let sliderIndex = 0;
    const track = document.getElementById('relatedTrack');
    const viewport = document.getElementById('relatedViewport');

    function getPages() {
        return track ? track.querySelectorAll('.related-page') : [];
    }

    function updateSlider() {
        if (!track || !viewport) return;
        const pages = getPages();
        if (!pages.length) return;

        const gap = parseFloat(getComputedStyle(track).columnGap) || 20;
        const offset = sliderIndex * (viewport.clientWidth + gap);
        track.style.transform = `translate3d(${currentLanguage === 'ar' ? offset : -offset}px,0,0)`;

        document.querySelectorAll('.slider-dot').forEach((dot, index) => {
            dot.classList.toggle('active', index === sliderIndex);
        });
        document.getElementById('sliderPrev').disabled = sliderIndex === 0;
        document.getElementById('sliderNext').disabled = sliderIndex >= pages.length - 1;
    }

    function renderDots() {
        if (!track || !viewport) return;
        const dots = document.getElementById('sliderDots');
        const pages = getPages();
        dots.innerHTML = '';

        pages.forEach((page, index) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'slider-dot' + (index === 0 ? ' active' : '');
            dot.setAttribute('aria-label', `Page ${index + 1}`);
            dot.addEventListener('click', () => {
                sliderIndex = index;
                updateSlider();
            });
            dots.appendChild(dot);
        });
        updateSlider();
    }

    if (track && viewport) {
        document.getElementById('sliderNext').addEventListener('click', () => {
            sliderIndex = Math.min(getPages().length - 1, sliderIndex + 1);
            updateSlider();
        });
        document.getElementById('sliderPrev').addEventListener('click', () => {
            sliderIndex = Math.max(0, sliderIndex - 1);
            updateSlider();
        });

        let startX = 0,
            deltaX = 0,
            dragging = false;
        viewport.addEventListener('pointerdown', event => {
            if (event.pointerType === 'mouse' && event.button !== 0) return;
            dragging = true;
            startX = event.clientX;
            deltaX = 0;
            viewport.classList.add('dragging');
            viewport.setPointerCapture(event.pointerId);
        });
        viewport.addEventListener('pointermove', event => {
            if (!dragging) return;
            deltaX = event.clientX - startX;
        });

        function endDrag() {
            if (!dragging) return;
            dragging = false;
            viewport.classList.remove('dragging');
            if (Math.abs(deltaX) > 45) {
                sliderIndex = deltaX < 0 ?
                    Math.min(getPages().length - 1, sliderIndex + 1) :
                    Math.max(0, sliderIndex - 1);
                updateSlider();
            }
        }
        viewport.addEventListener('pointerup', endDrag);
        viewport.addEventListener('pointercancel', endDrag);
        renderDots();
    }

    window.addEventListener('resize', updateSlider);
    updateTotal();

    /* PROFESSIONAL HERO SLIDER */

    const heroSlides = document.querySelectorAll('.hero-slide');
    const heroDots = document.querySelectorAll('.hero-dot');
    const heroCounter = document.getElementById('heroCounter');
    const heroSection = document.getElementById('hero');

    let heroSlideIndex = 0;
    let heroTimer = null;
    let heroPaused = false;

    function updateHeroSlider() {

        if (!heroSlides.length) return;

        heroSlides.forEach((slide, index) => {
            slide.classList.toggle('active', index === heroSlideIndex);
        });

        heroDots.forEach((dot, index) => {
            dot.classList.toggle('active', index === heroSlideIndex);
        });

        if (heroCounter) {
            const current = String(heroSlideIndex + 1).padStart(2, '0');
            const total = String(heroSlides.length).padStart(2, '0');

            heroCounter.textContent = `${current} / ${total}`;
        }
    }

    function goToHeroSlide(index) {

        if (!heroSlides.length) return;

        heroSlideIndex = (index + heroSlides.length) % heroSlides.length;

        updateHeroSlider();
        restartHeroTimer();
    }

    function changeHeroSlide(direction) {
        goToHeroSlide(heroSlideIndex + direction);
    }

    function startHeroTimer() {

        clearInterval(heroTimer);

        if (heroSlides.length <= 1 || heroPaused) return;

        heroTimer = setInterval(() => {
            goToHeroSlide(heroSlideIndex + 1);
        }, 5000);
    }

    function restartHeroTimer() {
        clearInterval(heroTimer);
        startHeroTimer();
    }

    if (heroSection && heroSlides.length > 1) {

        heroSection.addEventListener('mouseenter', () => {
            heroPaused = true;
            clearInterval(heroTimer);
        });

        heroSection.addEventListener('mouseleave', () => {
            heroPaused = false;
            startHeroTimer();
        });

        let touchStartX = 0;

        heroSection.addEventListener('touchstart', event => {
            touchStartX = event.changedTouches[0].screenX;
        }, {
            passive: true
        });

        heroSection.addEventListener('touchend', event => {

            const touchEndX = event.changedTouches[0].screenX;
            const difference = touchStartX - touchEndX;

            if (Math.abs(difference) > 50) {
                changeHeroSlide(difference > 0 ? 1 : -1);
                restartHeroTimer();
            }

        }, {
            passive: true
        });

        startHeroTimer();
    }
</script>
@endsection