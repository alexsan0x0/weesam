@extends('layouts.app')

@section('title', t('Timeline', 'الخط الزمني'))

@section('content')
    <div class="timeline-hero">
        <h1>{{ t('Jordan Through Time', 'الأردن عبر الزمن') }}</h1>
        <p>{{ t('A journey through the ages — explore the rich history of Jordan\'s most iconic destinations', 'رحلة عبر العصور — استكشف التاريخ الغني لأشهر وجهات الأردن') }}</p>
    </div>

    <div class="timeline-page">
        <div class="timeline">
            @foreach ($places as $place)
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-card">
                    <img src="{{ $place->image }}" alt="{{ e($isArabic && $place->name_ar ? $place->name_ar : $place->name) }}" loading="lazy">
                    <div class="timeline-card-body">
                        <span class="timeline-year">{{ e($isArabic && $place->era_ar ? $place->era_ar : ($place->era ?? t('Ancient', 'قديم'))) }}</span>
                        <h3>{{ e($isArabic && $place->name_ar ? $place->name_ar : $place->name) }}</h3>
                        <p>{{ e($isArabic && $place->description_ar ? $place->description_ar : $place->description) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection
