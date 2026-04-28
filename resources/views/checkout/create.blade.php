@extends('layouts.app')

@section('content')
<div class="container">
    <section class="surface-panel mb-4">
        <div class="eyebrow">Поддержка клуба</div>
        <h1 class="section-title">Демо-подписка</h1>
        <p class="section-copy mb-0">Это не настоящая оплата: экран создаёт внутреннюю заявку, чтобы можно было обкатать логику тарифов и кабинета.</p>
    </section>

    <section class="surface-panel">
        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf

            <div class="row g-4">
                @foreach($plans as $plan)
                    <div class="col-12 col-md-6">
                        <label class="plan-card">
                            <input type="radio" name="plan_id" value="{{ $plan->id }}" class="plan-radio" {{ old('plan_id') == $plan->id ? 'checked' : '' }}>
                            <span class="plan-name">{{ $plan->name }}</span>
                            <span class="plan-price">{{ number_format($plan->price_cents / 100, 2, '.', ' ') }} {{ $plan->currency }}</span>
                            <span class="plan-description">{{ $plan->description ?: 'Без описания' }}</span>
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex gap-3 flex-wrap align-items-center">
                <button class="club-button">Создать заявку</button>
                <span class="section-copy mb-0">Можно оставить и без выбора тарифа: тогда заявка будет создана с нулевой суммой.</span>
            </div>
        </form>
    </section>
</div>
@endsection
