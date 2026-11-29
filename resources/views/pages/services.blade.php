@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cutivis provides medical dermatology, phototherapy, skin biopsy pathways, inpatient derm consults, patch testing, and biologic infusion education across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['medical-dermatology','Medical Dermatology','https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80'],
                ['phototherapy','Phototherapy','https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1600&q=80'],
                ['skin-biopsy-pathway','Skin Biopsy Pathway','https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1600&q=80'],
                ['inpatient-derm-consult','Inpatient Derm Consult','https://images.unsplash.com/photo-1445308394109-4ec2920981b1?auto=format&fit=crop&w=1600&q=80'],
                ['patch-testing','Patch Testing','https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=1600&q=80'],
                ['biologic-education','Biologic Education','https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
