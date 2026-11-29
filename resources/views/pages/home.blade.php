@extends('layouts.app')

@section('title', 'Cutivis Dermatology Hospital')
@section('meta_description', 'Chicago medical derm boards, phototherapy calendars, and biopsy windows — so every skin pathway has an honest next step before treatment day.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cutivis<br>Dermatology Hospital</h1>
        <p>Chicago medical derm boards, phototherapy calendars, and biopsy windows — so every skin pathway has an honest next step before treatment day.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a dermatology visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse hospital services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cutivis provides medical dermatology, phototherapy, skin biopsy pathways, inpatient derm consults, patch testing, and biologic infusion education across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['medical-dermatology','Medical Dermatology','Clinic visits with lesion maps.','https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80'],
                ['phototherapy','Phototherapy','Light therapy with dose clocks.','https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1600&q=80'],
                ['skin-biopsy-pathway','Skin Biopsy Pathway','Biopsy with pathology clocks.','https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Chicagoland refers to Cutivis</h2>
        <p class="lede">A dermatology hospital that treats clinics, phototherapy, and biopsy results as one board — not three apps that never sync.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Clinic boards that stick</h3>
                <p>Visit notes and photo lots live on the derm job.</p>
            </div>
            <div class="panel">
                <h3>Phototherapy tracked</h3>
                <p>Light sessions share one file with dose history.</p>
            </div>
            <div class="panel">
                <h3>ERP-run derm ops</h3>
                <p>Referrals, inventory, invoices, and biopsies stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cutivis ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>52</strong> Visits this week</div>
                    <div class="metric"><strong>$224k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Photo slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
