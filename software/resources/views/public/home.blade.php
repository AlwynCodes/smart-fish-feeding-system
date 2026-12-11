
@extends('layouts.public')

@section('title', 'FeedSense | Smart Fishpond Management')

@section('description', 'Discover FeedSense, a student-developed smart fishpond management system by Fantastic4.')

@section('content')

<style>
    .fs-home {
        font-family: 'Figtree', sans-serif;
        color: #374151;
    }

    .fs-home *,
    .fs-home *::before,
    .fs-home *::after {
        box-sizing: border-box;
    }

    .fs-button {
        display: inline-flex;
        min-width: 220px;
        min-height: 54px;
        align-items: center;
        justify-content: center;
        padding: 14px 26px;
        border: 2px solid transparent;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.4;
        text-align: center;
        text-decoration: none;
        transition: all .2s ease;
    }

    .fs-button:hover {
        transform: translateY(-2px);
    }

    .fs-button-primary {
        background: #2585C7;
        border-color: #2585C7;
        color: white;
        box-shadow: 0 4px 10px rgba(37,133,199,.15);
    }

    .fs-button-primary:hover {
        background: #1D6FA8;
        border-color: #1D6FA8;
    }

    .fs-section-label {
        display: inline-block;
        color: #2585C7;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .fs-section-heading {
        margin: 0 auto;
        color: #142D4A;
        font-size: clamp(28px, 3vw, 38px);
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -.5px;
    }

    .fs-section-description {
        max-width: 700px;
        margin: 18px auto 0;
        color: #64748B;
        font-size: 16px;
        line-height: 1.85;
    }


    /* HERO */
    .fs-hero {
        position: relative;
        display: flex;
        min-height: 345px;
        align-items: center;
        overflow: hidden;
        padding: 58px 24px;
        background: #142D4A;
        isolation: isolate;
    }

    .fs-hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .fs-hero-text {
        max-width: 780px;
    }

    .fs-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 16px;
        border: 1px solid rgba(191,219,254,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.10);
        color: #BFE4FF;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.1px;
    }

    .fs-hero-dot {
        width: 9px;
        height: 9px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #38BDF8;
        box-shadow: 0 0 10px rgba(56,189,248,.55);
    }

    .fs-hero-title {
        margin-top: 25px;
        color: white;
        font-size: clamp(34px,4vw,46px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.8px;
    }

    .fs-hero-highlight {
        color: #7DD3FC;
    }

    .fs-hero-description {
        max-width: 700px;
        margin-top: 18px;
        color: #DCEBFA;
        font-size: 17px;
        line-height: 1.8;
    }

    .fs-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 28px;
    }

    .fs-hero-decor {
        position: absolute;
        z-index: 0;
        border: 34px solid rgba(125,211,252,.10);
        border-radius: 50%;
        pointer-events: none;
    }

    .fs-hero-circle-one {
        width: 380px;
        height: 380px;
        top: -185px;
        right: -110px;
    }

    .fs-hero-circle-two {
        width: 365px;
        height: 365px;
        right: 24%;
        bottom: -255px;
        border-width: 32px;
        border-color: rgba(125,211,252,.09);
    }

    .fs-hero-circle-three {
        width: 260px;
        height: 260px;
        top: -180px;
        right: 36%;
        border-width: 25px;
        border-color: rgba(255,255,255,.045);
    }

    .fs-hero-benefits {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 24px;
        margin-top: 27px;
        color: #DCEBFA;
        font-size: 13px;
    }

    .fs-hero-benefit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .fs-hero-benefit span {
        color: #7DD3FC;
        font-size: 16px;
        font-weight: 800;
    }


    /* CONNECTED FISHPOND INTRO */
    .fs-about-section {
        position: relative;
        overflow: hidden;
        padding: 88px 24px;
        background: #F1F6FC;
    }

    .fs-about-container {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 75px;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .fs-about-copy {
        max-width: 550px;
    }

    .fs-about-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #2585C7;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .fs-about-eyebrow::before {
        width: 25px;
        height: 2px;
        background: #2585C7;
        content: "";
    }

    .fs-about-title {
        margin-top: 24px;
        color: #142D4A;
        font-size: clamp(30px,3.5vw,42px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.8px;
    }

    .fs-about-title span {
        color: #2585C7;
    }

    .fs-about-description {
        margin-top: 20px;
        color: #5D6C7E;
        font-size: 15px;
        line-height: 1.9;
    }

    .fs-about-points {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin-top: 30px;
    }

    .fs-about-point {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .fs-about-point-icon {
        display: flex;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #D9EAF8;
        border-radius: 12px;
        background: white;
        color: #2585C7;
        font-size: 19px;
    }

    .fs-about-point-title {
        color: #142D4A;
        font-size: 15px;
        font-weight: 800;
    }

    .fs-about-point-description {
        margin-top: 4px;
        color: #64748B;
        font-size: 13px;
        line-height: 1.7;
    }


    /* POND VISUAL */
    .fs-about-visual {
        position: relative;
        min-height: 440px;
        padding: 27px;
        overflow: hidden;
        border: 1px solid #D2E5F6;
        border-radius: 26px;
        background:
            radial-gradient(circle at 85% 12%, rgba(125,211,252,.28), transparent 30%),
            linear-gradient(145deg, #DCECFB 0%, #EDF5FC 48%, #D9EAF8 100%);
        box-shadow: 0 18px 45px rgba(31,78,121,.10);
    }

    .fs-visual-caption {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .fs-visual-caption-title {
        color: #142D4A;
        font-size: 14px;
        font-weight: 800;
    }

    .fs-visual-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border: 1px solid rgba(37,133,199,.13);
        border-radius: 30px;
        background: rgba(255,255,255,.82);
        color: #2585C7;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .fs-visual-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #38BDF8;
    }

    .fs-pond-art {
        position: relative;
        display: flex;
        min-height: 290px;
        align-items: center;
        justify-content: center;
        margin-top: 14px;
    }

    .fs-pond-halo {
        position: absolute;
        width: 290px;
        height: 290px;
        border: 1px solid rgba(37,133,199,.14);
        border-radius: 50%;
    }

    .fs-pond-halo::before,
    .fs-pond-halo::after {
        position: absolute;
        inset: 22px;
        border: 1px solid rgba(37,133,199,.14);
        border-radius: 50%;
        content: "";
    }

    .fs-pond-halo::after {
        inset: 48px;
    }

    .fs-pond {
        position: relative;
        z-index: 1;
        display: flex;
        width: 250px;
        height: 155px;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 9px solid rgba(255,255,255,.65);
        border-radius: 50%;
        background: linear-gradient(145deg, #2D91C8, #175A91 60%, #12436D);
        box-shadow:
            0 20px 35px rgba(20,72,114,.24),
            inset 0 0 25px rgba(255,255,255,.14);
    }

    .fs-pond::before,
    .fs-pond::after {
        position: absolute;
        border: 1px solid rgba(255,255,255,.32);
        border-radius: 50%;
        content: "";
    }

    .fs-pond::before {
        width: 185px;
        height: 85px;
    }

    .fs-pond::after {
        width: 130px;
        height: 54px;
    }

    .fs-pond-fish {
        position: relative;
        z-index: 2;
        display: flex;
        gap: 9px;
        align-items: center;
        color: #DDF4FF;
        font-size: 32px;
        filter: drop-shadow(0 3px 5px rgba(0,0,0,.12));
    }

    .fs-pond-fish span:nth-child(2) {
        font-size: 22px;
    }

    .fs-pond-sensor {
        position: absolute;
        top: 27px;
        right: 20%;
        z-index: 2;
        display: flex;
        width: 46px;
        height: 46px;
        align-items: center;
        justify-content: center;
        border: 4px solid rgba(255,255,255,.8);
        border-radius: 50%;
        background: #2585C7;
        color: white;
        font-size: 19px;
        box-shadow: 0 5px 15px rgba(20,45,74,.16);
    }

    .fs-pond-ripple {
        position: absolute;
        left: 18%;
        bottom: 30px;
        width: 70px;
        height: 22px;
        border: 2px solid rgba(255,255,255,.42);
        border-radius: 50%;
        transform: rotate(-12deg);
    }

    .fs-pond-ripple-two {
        left: 65%;
        bottom: 46px;
        width: 45px;
        height: 14px;
    }

    .fs-visual-tile {
        position: absolute;
        z-index: 3;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px 15px;
        border: 1px solid rgba(226,238,248,.95);
        border-radius: 14px;
        background: rgba(255,255,255,.96);
        box-shadow: 0 10px 22px rgba(20,45,74,.12);
    }

    .fs-visual-tile-one {
        top: 88px;
        left: 12px;
    }

    .fs-visual-tile-two {
        right: 10px;
        bottom: 77px;
    }

    .fs-visual-tile-icon {
        display: flex;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #EAF4FC;
        color: #2585C7;
        font-size: 17px;
    }

    .fs-visual-tile-title {
        color: #142D4A;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .fs-visual-tile-subtitle {
        margin-top: 3px;
        color: #718096;
        font-size: 10px;
        white-space: nowrap;
    }

    .fs-visual-footer {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding-top: 13px;
        border-top: 1px solid rgba(37,133,199,.14);
        color: #45647F;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
    }

    .fs-visual-footer span {
        color: #2585C7;
        font-size: 17px;
    }


    /* FEATURES */
    .fs-feature-grid {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 26px;
        margin-top: 45px;
    }

    .fs-card {
        height: 100%;
        padding: 30px;
        border: 1px solid #E5EAF0;
        border-radius: 17px;
        background: white;
        box-shadow: 0 4px 14px rgba(20,45,74,.035);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .fs-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(20,45,74,.075);
    }

    .fs-feature-icon,
    .fs-package-icon {
        display: flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #EAF4FC;
        font-size: 27px;
    }

    .fs-card-title {
        margin-top: 23px;
        color: #142D4A;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.4;
    }

    .fs-card-description {
        margin-top: 12px;
        color: #64748B;
        font-size: 14px;
        line-height: 1.85;
    }


    /* HOW IT WORKS */
    .fs-process-grid {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .fs-process-card {
        display: flex;
        align-items: flex-start;
        gap: 17px;
        padding: 22px 24px;
        border: 1px solid #E9EEF5;
        border-radius: 15px;
        background: white;
        box-shadow: 0 3px 12px rgba(20,45,74,.035);
    }

    .fs-process-number {
        display: flex;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #E4F2FC;
        color: #2585C7;
        font-weight: 800;
    }


    /* PACKAGE SECTION */
    .fs-package-section {
        padding: 82px 24px 90px;
        background: #FFFFFF;
    }

    .fs-package-intro {
        max-width: 760px;
        margin: 0 auto;
        text-align: center;
    }

    .fs-package-subheading {
        margin-top: 43px;
        text-align: center;
    }

    .fs-package-subheading h3 {
        color: #142D4A;
        font-size: 25px;
        font-weight: 800;
        line-height: 1.3;
    }

    .fs-package-subheading p {
        max-width: 620px;
        margin: 12px auto 0;
        color: #64748B;
        font-size: 15px;
        line-height: 1.8;
    }

    .fs-package-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 24px;
        margin-top: 30px;
    }

    .fs-package-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        height: 100%;
        padding: 30px;
        border: 1px solid #E3EAF1;
        border-radius: 17px;
        background: #FFFFFF;
        box-shadow: 0 4px 14px rgba(20,45,74,.035);
        transition: border-color .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    .fs-package-card:hover {
        border-color: #C6E0F5;
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(20,45,74,.065);
    }

    .fs-package-title {
        margin-top: 19px;
        color: #142D4A;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.4;
    }

    .fs-package-description {
        margin-top: 11px;
        color: #64748B;
        font-size: 14px;
        line-height: 1.8;
    }

    .fs-package-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 20px;
        padding: 0;
        list-style: none;
    }

    .fs-package-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #475569;
        font-size: 14px;
        line-height: 1.65;
    }

    .fs-check {
        display: flex;
        width: 21px;
        height: 21px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #EAF4FC;
        color: #2585C7;
        font-size: 12px;
        font-weight: 800;
    }


    /* PRICING */
    .fs-price-section {
        margin-top: 65px;
        padding: 52px 28px;
        border: 1px solid #E1EBF5;
        border-radius: 22px;
        background: #F1F6FC;
        scroll-margin-top: 110px;
    }

    .fs-price-heading {
        text-align: center;
    }

    .fs-price-heading h3 {
        margin-top: 13px;
        color: #142D4A;
        font-size: clamp(27px,3vw,34px);
        font-weight: 800;
        line-height: 1.3;
    }

    .fs-price-heading p {
        max-width: 570px;
        margin: 12px auto 0;
        color: #64748B;
        font-size: 15px;
        line-height: 1.8;
    }

    .fs-price-card {
        max-width: 740px;
        margin: 32px auto 0;
        overflow: hidden;
        border: 1px solid #DCEAF7;
        border-radius: 18px;
        background: white;
        box-shadow: 0 10px 28px rgba(20,45,74,.075);
    }

    .fs-price-header {
        padding: 31px 25px;
        background: #142D4A;
        text-align: center;
    }

    .fs-price-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 17px;
        border-radius: 30px;
        background: #E4F2FC;
        color: #2585C7;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .fs-price-name {
        margin-top: 17px;
        color: white;
        font-size: 29px;
        font-weight: 800;
        line-height: 1.3;
    }

    .fs-price-tagline {
        margin-top: 9px;
        color: #DCEBFA;
        font-size: 14px;
        line-height: 1.7;
    }

    .fs-price-display {
        padding: 34px 25px;
        border-bottom: 1px solid #E5EAF0;
        background: #F8FBFE;
        text-align: center;
    }

    .fs-price-label {
        color: #64748B;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }

    .fs-price-value {
        margin-top: 15px;
        color: #142D4A;
        font-size: clamp(34px,5vw,45px);
        font-weight: 800;
        line-height: 1.2;
    }

    .fs-price-pending {
        margin-top: 15px;
        color: #2585C7;
        font-size: clamp(25px,4vw,33px);
        font-weight: 800;
        line-height: 1.3;
    }

    .fs-price-note {
        max-width: 500px;
        margin: 12px auto 0;
        color: #64748B;
        font-size: 13px;
        line-height: 1.75;
    }

    .fs-price-footer {
        padding: 28px 25px 32px;
        text-align: center;
    }

    .fs-price-footer p {
        max-width: 530px;
        margin: 15px auto 0;
        color: #64748B;
        font-size: 13px;
        line-height: 1.8;
    }


    /* FULL ABOUT SECTION */
    .fs-full-about {
        padding: 88px 24px 94px;
        background: #F1F6FC;
        scroll-margin-top: 110px;
    }

    .fs-full-about-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .fs-full-about-heading {
        max-width: 790px;
        margin: 0 auto;
        text-align: center;
    }

    .fs-full-about-heading h2 {
        margin-top: 18px;
        color: #142D4A;
        font-size: clamp(30px,3.5vw,42px);
        font-weight: 800;
        line-height: 1.2;
    }

    .fs-full-about-heading p {
        margin-top: 18px;
        color: #64748B;
        font-size: 16px;
        line-height: 1.9;
    }

    .fs-about-story {
        display: grid;
        grid-template-columns: 1.1fr .9fr;
        gap: 28px;
        margin-top: 52px;
    }

    .fs-about-story-main {
        padding: 36px;
        border: 1px solid #DFEAF4;
        border-radius: 20px;
        background: white;
        box-shadow: 0 5px 18px rgba(20,45,74,.04);
    }

    .fs-about-story-main h3 {
        color: #142D4A;
        font-size: 23px;
        font-weight: 800;
    }

    .fs-about-story-main p {
        margin-top: 17px;
        color: #5D6C7E;
        font-size: 15px;
        line-height: 1.9;
    }

    .fs-about-facts {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .fs-about-fact {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 22px;
        border: 1px solid #DFEAF4;
        border-radius: 17px;
        background: white;
    }

    .fs-about-fact-icon {
        display: flex;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #EAF4FC;
        font-size: 20px;
    }

    .fs-about-fact h4 {
        color: #142D4A;
        font-size: 15px;
        font-weight: 800;
    }

    .fs-about-fact p {
        margin-top: 6px;
        color: #64748B;
        font-size: 13px;
        line-height: 1.7;
    }


    /* MISSION AND VISION */
    .fs-mission-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 25px;
        margin-top: 28px;
    }

    .fs-mission-card {
        padding: 33px;
        border: 1px solid #DFEAF4;
        border-radius: 18px;
        background: white;
        box-shadow: 0 5px 18px rgba(20,45,74,.035);
    }

    .fs-mission-icon {
        display: flex;
        width: 51px;
        height: 51px;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #EAF4FC;
        font-size: 23px;
    }

    .fs-mission-card h3 {
        margin-top: 20px;
        color: #142D4A;
        font-size: 21px;
        font-weight: 800;
    }

    .fs-mission-card p {
        margin-top: 13px;
        color: #64748B;
        font-size: 15px;
        line-height: 1.9;
    }


    /* TEAM */
    .fs-team-section {
        margin-top: 65px;
    }

    .fs-team-heading {
        text-align: center;
    }

    .fs-team-heading h3 {
        margin-top: 14px;
        color: #142D4A;
        font-size: 29px;
        font-weight: 800;
    }

    .fs-team-heading p {
        max-width: 650px;
        margin: 12px auto 0;
        color: #64748B;
        font-size: 15px;
        line-height: 1.8;
    }

    .fs-team-card {
        display: grid;
        grid-template-columns: repeat(4,minmax(0,1fr));
        gap: 17px;
        margin-top: 30px;
    }

    .fs-team-member {
        min-height: 155px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 23px 18px;
        border: 1px solid #DFEAF4;
        border-radius: 16px;
        background: white;
        text-align: center;
        box-shadow: 0 4px 14px rgba(20,45,74,.035);
    }

    .fs-team-initial {
        display: flex;
        width: 43px;
        height: 43px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border-radius: 50%;
        background: #E4F2FC;
        color: #2585C7;
        font-size: 15px;
        font-weight: 800;
    }

    .fs-team-name {
        color: #142D4A;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.5;
    }

    .fs-team-role {
        margin-top: 6px;
        color: #8291A3;
        font-size: 11px;
        line-height: 1.5;
    }


    /* CONTACT */
    .fs-contact-panel {
        display: grid;
        grid-template-columns: .9fr 1.1fr;
        gap: 36px;
        margin-top: 65px;
        padding: 38px;
        overflow: hidden;
        border-radius: 22px;
        background: #142D4A;
    }

    .fs-contact-intro h3 {
        color: white;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.3;
    }

    .fs-contact-intro p {
        margin-top: 14px;
        color: #DCEBFA;
        font-size: 14px;
        line-height: 1.8;
    }

    .fs-contact-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
        justify-content: center;
    }

    .fs-contact-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px 17px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 12px;
        background: rgba(255,255,255,.07);
        color: white;
        text-decoration: none;
        transition: background .2s ease;
    }

    .fs-contact-item:hover {
        background: rgba(255,255,255,.13);
    }

    .fs-contact-icon {
        display: flex;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(125,211,252,.15);
        color: #7DD3FC;
        font-size: 17px;
    }

    .fs-contact-caption {
        color: #AFC9E0;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .fs-contact-value {
        margin-top: 3px;
        overflow-wrap: anywhere;
        color: white;
        font-size: 14px;
        font-weight: 600;
    }


    /* RESPONSIVE */
    @media (max-width: 950px) {
        .fs-about-container {
            gap: 38px;
        }

        .fs-about-visual {
            min-height: 400px;
        }

        .fs-team-card {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }
    }

    @media (max-width: 850px) {
        .fs-feature-grid {
            grid-template-columns: 1fr;
        }

        .fs-card {
            padding: 27px;
        }

        .fs-about-container {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .fs-about-copy {
            max-width: 700px;
        }

        .fs-about-visual {
            width: 100%;
            max-width: 620px;
            margin: 0 auto;
        }

        .fs-about-story {
            grid-template-columns: 1fr;
        }

        .fs-contact-panel {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 700px) {
        .fs-package-grid,
        .fs-mission-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .fs-hero {
            min-height: auto;
            padding: 65px 22px;
        }

        .fs-hero-title {
            font-size: 34px;
        }

        .fs-hero-description {
            font-size: 16px;
        }

        .fs-hero-actions {
            flex-direction: column;
            align-items: flex-start;
        }

        .fs-hero-benefits {
            flex-direction: column;
            gap: 9px;
        }

        .fs-hero-circle-one {
            right: -260px;
        }

        .fs-hero-circle-two {
            right: -160px;
        }

        .fs-about-section {
            padding: 65px 20px;
        }

        .fs-about-title {
            font-size: 32px;
        }

        .fs-about-description {
            font-size: 15px;
        }

        .fs-about-visual {
            min-height: 370px;
            padding: 19px;
        }

        .fs-pond-art {
            min-height: 245px;
        }

        .fs-pond {
            width: 215px;
            height: 135px;
        }

        .fs-pond-halo {
            width: 245px;
            height: 245px;
        }

        .fs-visual-tile-one {
            top: 70px;
            left: -7px;
        }

        .fs-visual-tile-two {
            right: -7px;
            bottom: 46px;
        }

        .fs-visual-tile {
            gap: 7px;
            padding: 9px;
        }

        .fs-visual-tile-icon {
            width: 30px;
            height: 30px;
        }

        .fs-visual-tile-title {
            font-size: 9px;
        }

        .fs-visual-tile-subtitle {
            font-size: 8px;
        }

        .fs-package-section {
            padding: 65px 20px 70px;
        }

        .fs-package-subheading {
            margin-top: 34px;
        }

        .fs-package-card {
            padding: 25px;
        }

        .fs-package-grid {
            gap: 17px;
        }

        .fs-price-section {
            margin-top: 45px;
            padding: 30px 15px;
            border-radius: 16px;
        }

        .fs-price-header,
        .fs-price-display {
            padding: 27px 20px;
        }

        .fs-price-footer {
            padding: 25px 18px;
        }

        .fs-price-name {
            font-size: 26px;
        }

        .fs-button {
            width: 100%;
            max-width: 320px;
        }

        .fs-full-about {
            padding: 68px 20px;
        }

        .fs-about-story-main,
        .fs-mission-card {
            padding: 26px;
        }

        .fs-team-card {
            gap: 12px;
        }

        .fs-team-member {
            min-height: 145px;
            padding: 18px 12px;
        }

        .fs-team-name {
            font-size: 12px;
        }

        .fs-contact-panel {
            gap: 25px;
            padding: 25px 19px;
        }

        .fs-contact-value {
            font-size: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .fs-button,
        .fs-card,
        .fs-package-card,
        .fs-contact-item {
            transition: none;
        }
    }
</style>


<div class="fs-home">


    <!-- HERO -->
    <section id="home" class="fs-hero">

        <div class="fs-hero-decor fs-hero-circle-one" aria-hidden="true"></div>
        <div class="fs-hero-decor fs-hero-circle-two" aria-hidden="true"></div>
        <div class="fs-hero-decor fs-hero-circle-three" aria-hidden="true"></div>

        <div class="fs-hero-content">

            <div class="fs-hero-text">

                <span class="fs-hero-badge">
                    <span class="fs-hero-dot"></span>
                    SMART FISHPOND MANAGEMENT SYSTEM
                </span>

                <h1 class="fs-hero-title">
                    Smarter Fishpond Management
                    <span class="fs-hero-highlight">Starts Here.</span>
                </h1>

                <p class="fs-hero-description">
                    Take better control of your fishpond through smart monitoring,
                    automated fish feeding, feeding schedules, and live pond feeder monitoring.
                    FeedSense helps make fishpond management more convenient
                    and informed.
                </p>

                <div class="fs-hero-actions" style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">

                    <a href="{{ asset('FeedSense.apk') }}" download
                       class="fs-button fs-button-primary">
                        Download Android APK
                    </a>

                    <a href="{{ route('mobile.dashboard') }}"
                       class="fs-button" style="background:rgba(255,255,255,0.12);border-color:rgba(255,255,255,0.35);color:#fff;">
                        Open Mobile App
                    </a>

                </div>

                <div style="margin-top:20px;padding:14px 18px;border-radius:12px;background:rgba(255,255,255,0.10);border:1px solid rgba(191,219,254,0.28);color:#E2E8F0;display:flex;flex-wrap:wrap;gap:12px 24px;align-items:center;font-size:14px;">
                    <strong style="color:#fff;">Contact Us:</strong>
                    <span>Gmail: <a href="mailto:kentneri553@gmail.com" style="color:#93C5FD;text-decoration:underline;font-weight:600;">kentneri553@gmail.com</a></span>
                    <span>Facebook: <a href="https://www.facebook.com/profile.php?id=61597654100976" target="_blank" rel="noopener noreferrer" style="color:#93C5FD;text-decoration:underline;font-weight:600;">FeedSense Facebook Page</a></span>
                </div>

                <div class="fs-hero-benefits">

                    <div class="fs-hero-benefit">
                        <span>✓</span>
                        Active Pond Monitoring
                    </div>

                    <div class="fs-hero-benefit">
                        <span>✓</span>
                        Automated Fish Feeding
                    </div>

                    <div class="fs-hero-benefit">
                        <span>✓</span>
                        Mobile App Notifications
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CONNECTED FISHPOND MANAGEMENT INTRO -->
    <section class="fs-about-section">

        <div class="fs-about-container">


            <div class="fs-about-copy">

                <span class="fs-about-eyebrow">
                    A Connected Approach
                </span>

                <h2 class="fs-about-title">
                    A Smarter Way to Care for Your
                    <span>Fishpond.</span>
                </h2>

                <p class="fs-about-description">
                    Managing a fishpond means keeping feeding schedules consistent,
                    dispensing accurate feed portions, and tracking active pond feeders.
                    These responsibilities can become difficult to manage manually every day.
                </p>

                <p class="fs-about-description">
                    FeedSense brings essential fishpond feeding and monitoring
                    together through connected technology. It helps
                    users track active pond feeders,
                    organize feeding schedules in the mobile app, and stay informed
                    through a centralized web dashboard.
                </p>

                <div class="fs-about-points">

                    <div class="fs-about-point">

                        <div class="fs-about-point-icon">📡</div>

                        <div>
                            <h3 class="fs-about-point-title">
                                Monitor Active Pond Feeders
                            </h3>

                            <p class="fs-about-point-description">
                                Track active ESP32 feeders, online status, and Eco Sleep mode.
                            </p>
                        </div>

                    </div>


                    <div class="fs-about-point">

                        <div class="fs-about-point-icon">🐟</div>

                        <div>
                            <h3 class="fs-about-point-title">
                                Organize Feeding Activities
                            </h3>

                            <p class="fs-about-point-description">
                                Manage feeding schedules and automated operation.
                            </p>
                        </div>

                    </div>


                    <div class="fs-about-point">

                        <div class="fs-about-point-icon">📊</div>

                        <div>
                            <h3 class="fs-about-point-title">
                                Manage From One Connected System
                            </h3>

                            <p class="fs-about-point-description">
                                Access monitoring information and system records.
                            </p>
                        </div>

                    </div>

                </div>

            </div>


            <!-- ILLUSTRATED FISHPOND -->
            <div class="fs-about-visual">

                <div class="fs-visual-caption">

                    <div class="fs-visual-caption-title">
                        Connected Fishpond Management
                    </div>

                    <span class="fs-visual-status">
                        <span class="fs-visual-status-dot"></span>
                        System Overview
                    </span>

                </div>


                <div class="fs-pond-art">

                    <div class="fs-pond-halo"></div>

                    <div class="fs-pond">

                        <div class="fs-pond-fish">
                            <span>🐟</span>
                            <span>🐠</span>
                        </div>

                        <div class="fs-pond-ripple"></div>
                        <div class="fs-pond-ripple fs-pond-ripple-two"></div>

                    </div>

                    <div class="fs-pond-sensor">🐟</div>


                    <div class="fs-visual-tile fs-visual-tile-one">

                        <div class="fs-visual-tile-icon">◉</div>

                        <div>
                            <div class="fs-visual-tile-title">
                                Feeder Status
                            </div>

                            <div class="fs-visual-tile-subtitle">
                                Online &amp; Eco Sleep
                            </div>
                        </div>

                    </div>


                    <div class="fs-visual-tile fs-visual-tile-two">

                        <div class="fs-visual-tile-icon">🐟</div>

                        <div>
                            <div class="fs-visual-tile-title">
                                Fish Feeding
                            </div>

                            <div class="fs-visual-tile-subtitle">
                                Scheduled automation
                            </div>
                        </div>

                    </div>

                </div>


                <div class="fs-visual-footer">
                    <span>✦</span>
                    Monitoring, feeding, and management in one system
                </div>

            </div>

        </div>

    </section>


    <!-- FEATURES -->
    <section class="bg-white px-6 py-16 md:py-20">

        <div class="mx-auto max-w-7xl">

            <div class="text-center">

                <span class="fs-section-label">
                    What FeedSense Offers
                </span>

                <h2 class="fs-section-heading mt-5">
                    Essential Tools for Smarter Fish Farming
                </h2>

                <p class="fs-section-description">
                    Monitor active pond feeders and simplify everyday
                    automated fish feeding with connected technology.
                </p>

            </div>


            <div class="fs-feature-grid">

                <div class="fs-card">

                    <div class="fs-feature-icon">📡</div>

                    <h3 class="fs-card-title">
                        Active Pond Monitoring
                    </h3>

                    <p class="fs-card-description">
                        Track active paired ponds, ESP32 feeder online/offline status,
                        Eco Sleep mode, and recent feeding activity in real time.
                    </p>

                </div>


                <div class="fs-card">

                    <div class="fs-feature-icon">🐟</div>

                    <h3 class="fs-card-title">
                        Automated Fish Feeding
                    </h3>

                    <p class="fs-card-description">
                        Control manual dispensing and automated feeding schedules from
                        the mobile app via Cloud MQTT or nearby Bluetooth.
                    </p>

                </div>


                <div class="fs-card">

                    <div class="fs-feature-icon">🔔</div>

                    <h3 class="fs-card-title">
                        Scheduled Feed Notifications
                    </h3>

                    <p class="fs-card-description">
                        Receive instant notification bell updates in the mobile app
                        whenever scheduled feedings are completed or unsuccessful.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- HOW IT WORKS -->
    <section id="how-it-works"
             class="bg-[#F1F6FC] px-6 py-16 md:py-20">

        <div class="mx-auto grid max-w-7xl items-center gap-12 md:grid-cols-2 md:gap-16">

            <div>

                <span class="fs-section-label">
                    Simple Process
                </span>

                <h2 class="fs-section-heading mt-5">
                    Getting Started with FeedSense
                </h2>

                <p class="mt-6 text-lg leading-8 text-gray-600">
                    From downloading the mobile app to pairing your ESP32 feeder,
                    getting started with FeedSense takes just a few minutes.
                </p>

            </div>


            <div class="fs-process-grid">

                <div class="fs-process-card">

                    <div class="fs-process-number">1</div>

                    <div>
                        <h3 class="font-bold text-[#142D4A]">
                            Download the Mobile App
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-gray-600">
                            Install the FeedSense Android APK or open the mobile web app.
                        </p>
                    </div>

                </div>


                <div class="fs-process-card">

                    <div class="fs-process-number">2</div>

                    <div>
                        <h3 class="font-bold text-[#142D4A]">
                            Create Your Account
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-gray-600">
                            Sign in or register an account directly inside the FeedSense app.
                        </p>
                    </div>

                </div>


                <div class="fs-process-card">

                    <div class="fs-process-number">3</div>

                    <div>
                        <h3 class="font-bold text-[#142D4A]">
                            Pair ESP32 &amp; Wi-Fi
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-gray-600">
                            Auto-detect your ESP32 by MAC address, name your pond, and select your Wi-Fi.
                        </p>
                    </div>

                </div>


                <div class="fs-process-card">

                    <div class="fs-process-number">4</div>

                    <div>
                        <h3 class="font-bold text-[#142D4A]">
                            Installation and Monitoring
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-gray-600">
                            Have your hardware installed and begin monitoring your fishpond.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- FEEDSENSE BASIC PACKAGE -->
    <section id="hardware-package" class="fs-package-section">

        <div class="mx-auto max-w-7xl">


            <div class="fs-package-intro">

                <span class="fs-section-label">
                    The FeedSense System
                </span>

                <h2 class="fs-section-heading mt-5">
                    Explore the FeedSense Basic Package
                </h2>

                <p class="fs-section-description">
                    Discover exactly what comes with the package,
                    including its monitoring, feeding, and installation features.
                </p>

            </div>


            <div class="fs-package-subheading">

                <h3>What's Included</h3>

                <p>
                    Four essential parts of the FeedSense system,
                    brought together in one package.
                </p>

            </div>


            <div class="fs-package-grid">


                <article class="fs-package-card">

                    <div class="fs-package-icon">📡</div>

                    <h3 class="fs-package-title">
                        Active Pond Monitoring
                    </h3>

                    <p class="fs-package-description">
                        Track active ponds and connected ESP32 feeders
                        live on the FeedSense web dashboard.
                    </p>

                    <ul class="fs-package-list">
                        <li><span class="fs-check">✓</span><span>Live ESP32 feeder online/offline status</span></li>
                        <li><span class="fs-check">✓</span><span>Unique MAC-based pond pairing &amp; naming</span></li>
                        <li><span class="fs-check">✓</span><span>Recorded monitoring information</span></li>
                    </ul>

                </article>


                <article class="fs-package-card">

                    <div class="fs-package-icon">🐟</div>

                    <h3 class="fs-package-title">
                        Automated Fish Feeding
                    </h3>

                    <p class="fs-package-description">
                        Organize feeding activities through scheduled
                        feeding and automated operation.
                    </p>

                    <ul class="fs-package-list">
                        <li><span class="fs-check">✓</span><span>Feeding schedule management</span></li>
                        <li><span class="fs-check">✓</span><span>Automated feeder operation</span></li>
                        <li><span class="fs-check">✓</span><span>Feeding activity records</span></li>
                    </ul>

                </article>


                <article class="fs-package-card">

                    <div class="fs-package-icon">📡</div>

                    <h3 class="fs-package-title">
                        Mobile Feeder App &amp; Notifications
                    </h3>

                    <p class="fs-package-description">
                        Control your feeder from the FeedSense mobile app
                        via Cloud or Bluetooth and receive scheduled feed updates.
                    </p>

                    <ul class="fs-package-list">
                        <li><span class="fs-check">✓</span><span>Cloud MQTT &amp; Bluetooth feeder control</span></li>
                        <li><span class="fs-check">✓</span><span>In-app Wi-Fi network selection</span></li>
                        <li><span class="fs-check">✓</span><span>Scheduled feed notification bell</span></li>
                    </ul>

                </article>


                <article class="fs-package-card">

                    <div class="fs-package-icon">🛠️</div>

                    <h3 class="fs-package-title">
                        Hardware Setup and Installation
                    </h3>

                    <p class="fs-package-description">
                        Installation is included to help prepare
                        the system for use at your fishpond.
                    </p>

                    <ul class="fs-package-list">
                        <li><span class="fs-check">✓</span><span>Hardware setup</span></li>
                        <li><span class="fs-check">✓</span><span>System connection and configuration</span></li>
                        <li><span class="fs-check">✓</span><span>Installation at the fishpond</span></li>
                    </ul>

                </article>


            </div>


            <!-- PACKAGE PRICING -->
            <div id="package-pricing" class="fs-price-section">

                <div class="fs-price-heading">

                    <span class="fs-section-label">
                        Package Pricing
                    </span>

                    <h3>One Complete Package</h3>

                    <p>
                        Everything listed above is included in
                        the FeedSense Basic Package.
                    </p>

                </div>


                <div class="fs-price-card">

                    <div class="fs-price-header">

                        <span class="fs-price-badge">
                            Currently Available
                        </span>

                        <h4 class="fs-price-name">
                            FeedSense Basic
                        </h4>

                        <p class="fs-price-tagline">
                            Essential tools for smarter fishpond management
                        </p>

                    </div>


                    <div class="fs-price-display">

                        <p class="fs-price-label">
                            Package Price
                        </p>

                        @php
                            $packagePrice = config('feedsense.package_price');
                        @endphp

                        @if($packagePrice !== null && $packagePrice !== '' && is_numeric($packagePrice))

                            <div class="fs-price-value">
                                ₱{{ number_format((float) $packagePrice, 2) }}
                            </div>

                            <p class="fs-price-note">
                                Official FeedSense Basic Package price.
                            </p>

                        @else

                            <div class="fs-price-pending">
                                Price to be announced
                            </div>

                            <p class="fs-price-note">
                                The official package amount will be published
                                once confirmed by the FeedSense team.
                            </p>

                        @endif

                    </div>


                    <div class="fs-price-footer">

                        <a href="{{ asset('FeedSense.apk') }}" download
                           class="fs-button fs-button-primary">
                            Download Android APK
                        </a>

                        <p>
                            Questions or setup inquiries? Contact us at
                            <a href="mailto:kentneri553@gmail.com" style="color:#2585C7;font-weight:600;">kentneri553@gmail.com</a>
                            or message us on
                            <a href="https://www.facebook.com/profile.php?id=61597654100976" target="_blank" rel="noopener noreferrer" style="color:#2585C7;font-weight:600;">Facebook</a>.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- COMPREHENSIVE ABOUT SECTION -->
    <section id="about" class="fs-full-about">

        <div class="fs-full-about-container">


            <div class="fs-full-about-heading">

                <span class="fs-section-label">
                    About Us
                </span>

                <h2>
                    Technology with a Purpose. Built for Fish Farmers.
                </h2>

                <p>
                    FeedSense is a student-developed university project
                    created by Fantastic4. It brings together smart
                    pond monitoring and mobile-controlled automated feeding for
                    informed and organized fishpond management.
                </p>

            </div>


            <!-- PROJECT BACKGROUND -->
            <div class="fs-about-story">


                <article class="fs-about-story-main">

                    <span class="fs-section-label">
                        Our Background
                    </span>

                    <h3 class="mt-5">
                        Making Everyday Fishpond Management More Connected
                    </h3>

                    <p>
                        Fish farming requires consistent daily feeding and
                        reliable equipment oversight. Users need an easy way to
                        automate feed dispensing while keeping track of active
                        ponds and feeder status.
                    </p>

                    <p>
                        FeedSense was developed as a technology-based
                        approach to these everyday responsibilities.
                        By combining ESP32 automated feeding, mobile app control
                        (Cloud MQTT and Bluetooth), and centralized active pond monitoring,
                        the project makes automated fish feeding simple and reliable.
                    </p>

                    <p>
                        Developed as a university project, FeedSense
                        reflects the team's effort to apply technology
                        to a practical need in aquaculture, with an initial
                        focus on fish farmers in Iligan City, Mindanao,
                        Philippines.
                    </p>

                </article>


                <div class="fs-about-facts">


                    <div class="fs-about-fact">

                        <div class="fs-about-fact-icon">🎓</div>

                        <div>
                            <h4>Student-Developed Project</h4>

                            <p>
                                A university project developed by the
                                Fantastic4 team.
                            </p>
                        </div>

                    </div>


                    <div class="fs-about-fact">

                        <div class="fs-about-fact-icon">📍</div>

                        <div>
                            <h4>Initial Service Area</h4>

                            <p>
                                Iligan City, Mindanao, Philippines.
                            </p>
                        </div>

                    </div>


                    <div class="fs-about-fact">

                        <div class="fs-about-fact-icon">🌱</div>

                        <div>
                            <h4>Built Around Practical Needs</h4>

                            <p>
                                Focused on automated fish feeding,
                                mobile control, and active pond monitoring.
                            </p>
                        </div>

                    </div>


                </div>

            </div>


            <!-- MISSION AND VISION -->
            <div class="fs-mission-grid">


                <article class="fs-mission-card">

                    <div class="fs-mission-icon">🎯</div>

                    <h3>Our Mission</h3>

                    <p>
                        To develop accessible and practical technology
                        that helps fish farmers monitor important pond
                        conditions, organize feeding activities, and
                        make more informed decisions in managing their
                        fishponds.
                    </p>

                </article>


                <article class="fs-mission-card">

                    <div class="fs-mission-icon">🔭</div>

                    <h3>Our Vision</h3>

                    <p>
                        To contribute to a future where connected
                        technology supports more efficient, informed,
                        and responsible fishpond management, beginning
                        with farming communities in the Philippines.
                    </p>

                </article>


            </div>


            <!-- DEVELOPMENT TEAM -->
            <div class="fs-team-section">

                <div class="fs-team-heading">

                    <span class="fs-section-label">
                        The People Behind FeedSense
                    </span>

                    <h3>Meet Fantastic4</h3>

                    <p>
                        FeedSense is a collaborative university project
                        developed by these four student innovators.
                    </p>

                </div>


                <div class="fs-team-card">


                    <div class="fs-team-member">

                        <div class="fs-team-initial">RA</div>

                        <div class="fs-team-name">
                            Rabbah Alawi
                        </div>

                        <div class="fs-team-role">
                            Fantastic4 Team Member
                        </div>

                    </div>


                    <div class="fs-team-member">

                        <div class="fs-team-initial">KN</div>

                        <div class="fs-team-name">
                            Kent Jesser Neri
                        </div>

                        <div class="fs-team-role">
                            Fantastic4 Team Member
                        </div>

                    </div>


                    <div class="fs-team-member">

                        <div class="fs-team-initial">AR</div>

                        <div class="fs-team-name">
                            Alwyn Jade Reuyan
                        </div>

                        <div class="fs-team-role">
                            Fantastic4 Team Member
                        </div>

                    </div>


                    <div class="fs-team-member">

                        <div class="fs-team-initial">JR</div>

                        <div class="fs-team-name">
                            JC Ree F. Redelosa
                        </div>

                        <div class="fs-team-role">
                            Fantastic4 Team Member
                        </div>

                    </div>


                </div>

            </div>


            <!-- CONTACT INFORMATION -->
            <div class="fs-contact-panel">


                <div class="fs-contact-intro">

                    <span class="text-xs font-extrabold uppercase tracking-widest text-sky-300">
                        Get in Touch
                    </span>

                    <h3 class="mt-4">
                        Connect with FeedSense
                    </h3>

                    <p>
                        Have questions about the project, hardware setup,
                        or mobile app? Reach out to the
                        FeedSense team through our contact channels.
                    </p>

                </div>


                <div class="fs-contact-list">


                    <a href="mailto:kentneri553@gmail.com"
                       class="fs-contact-item">

                        <div class="fs-contact-icon">✉</div>

                        <div>
                            <div class="fs-contact-caption">
                                Email
                            </div>
                            <div style="font-weight:600;color:#142D4A;">kentneri553@gmail.com</div>
                        </div>
                    </a>

                    <a href="https://www.facebook.com/profile.php?id=61597654100976" target="_blank" rel="noopener noreferrer"
                       class="fs-contact-item">

                        <div class="fs-contact-icon">f</div>

                        <div>
                            <div class="fs-contact-caption">
                                Facebook
                            </div>
                            <div style="font-weight:600;color:#142D4A;">FeedSense Facebook Page</div>
                        </div>
                    </a>
                            </div>

                            <div class="fs-contact-value">
                                feedsensetechnology@gmail.com
                            </div>
                        </div>

                    </a>


                    <a href="tel:09126452755"
                       class="fs-contact-item">

                        <div class="fs-contact-icon">☎</div>

                        <div>
                            <div class="fs-contact-caption">
                                Phone
                            </div>

                            <div class="fs-contact-value">
                                09126452755
                            </div>
                        </div>

                    </a>


                    <div class="fs-contact-item">

                        <div class="fs-contact-icon">f</div>

                        <div>
                            <div class="fs-contact-caption">
                                Facebook
                            </div>

                            <div class="fs-contact-value">
                                feedsensetech
                            </div>
                        </div>

                    </div>


                </div>

            </div>

        </div>

    </section>


</div>

@endsection
