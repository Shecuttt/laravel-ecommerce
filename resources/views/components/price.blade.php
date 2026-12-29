@props(['amount'])
{{ Number::currency($amount, in: 'IDR', locale: 'id', precision: 0) }}