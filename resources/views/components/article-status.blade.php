@props(['status'])

{{-- Status clanka na srpskom, svaki status u svojoj boji (dijagram stanja) --}}
@php
    $nazivi = ['draft' => 'Nacrt', 'in_review' => 'Na pregledu', 'published' => 'Objavljen', 'archived' => 'Arhiviran'];
    $boje = ['draft' => 'bg-gray-100 text-gray-700', 'in_review' => 'bg-yellow-100 text-yellow-800', 'published' => 'bg-green-100 text-green-800', 'archived' => 'bg-blue-100 text-blue-800'];
@endphp

<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $boje[$status] }}">
    {{ $nazivi[$status] }}
</span>
