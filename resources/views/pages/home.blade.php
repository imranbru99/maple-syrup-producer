@extends('layouts.app')

@section('title', 'Sapstone Sugarbush')
@section('meta_description', 'Vermont maple from tapped stands to graded gallons — gravity lines, evaporator logs, and ERP-tracked lots for retailers, gift packs, and farm-shop buyers.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sapstone<br>Sugarbush</h1>
        <p>Vermont maple from tapped stands to graded gallons — gravity lines, evaporator logs, and ERP-tracked lots for retailers, gift packs, and farm-shop buyers.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request wholesale pricing</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View syrup offerings</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sapstone runs sugarbush tapping, sap collection, boiling & grading, bottling, wholesale fulfillment, and farm-shop retail across northern Vermont.</p>
        <div class="grid-3">
            @foreach([
                ['boiling-grading','Boiling & Grading','Density-checked draws with honest Vermont grade labels.','https://images.unsplash.com/photo-1418065460487-3e41a6c84dc5?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-fulfillment','Wholesale Fulfillment','Case picks and lot sheets for retailers.','https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=1600&q=80'],
                ['farm-shop-retail','Farm Shop Retail','Seasonal tastings and gift jugs in Stowe.','https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why buyers choose Sapstone</h2>
        <p class="lede">Sugarmakers who treat grade honesty, lot codes, and boil-day notes as seriously as the amber in the jug.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Grade-true lots</h3>
                <p>Golden through very dark labeled from hydrometer and taste notes — not wishful marketing.</p>
            </div>
            <div class="panel">
                <h3>Boil-day ERP</h3>
                <p>Sap runs, fuel, and bottling counts live on the same job record as wholesale invoices.</p>
            </div>
            <div class="panel">
                <h3>Retail-ready packs</h3>
                <p>Pints, quarts, and gift jugs with case counts you can trust at receiving.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sapstone ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>9</strong> Active lots</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>420</strong> Jugs ready</div>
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
