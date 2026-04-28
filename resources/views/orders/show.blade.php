@extends('layouts.app')

@section('content')
<div class="container">
    <section class="surface-panel">
        <div class="eyebrow">Заявка клуба</div>
        <h1 class="section-title">Заявка #{{ $order->id }}</h1>
        <p class="section-copy">Здесь хранится демо-результат оформления подписки. Его удобно использовать как базу для будущей интеграции с реальной оплатой.</p>

        <div class="meta-grid mt-4">
            <div>
                <span class="meta-label">Статус</span>
                <span class="meta-value">{{ $order->status }}</span>
            </div>
            <div>
                <span class="meta-label">Сумма</span>
                <span class="meta-value">{{ number_format($order->amount_cents / 100, 2, '.', ' ') }} {{ $order->currency }}</span>
            </div>
            <div>
                <span class="meta-label">Тариф</span>
                <span class="meta-value">{{ $order->plan ? $order->plan->name : 'Без тарифа' }}</span>
            </div>
            <div>
                <span class="meta-label">Провайдер</span>
                <span class="meta-value">{{ $order->provider }}</span>
            </div>
        </div>
    </section>
</div>
@endsection
