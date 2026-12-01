@extends('layouts.app')

@section('title', 'Sunnest Kindergarten')
@section('meta_description', 'Denver full-day kindergarten with play studios, allergy-aware snack runs, and tuition plans on one ERP — teachers and the front desk see the same child profile.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sunnest<br>Kindergarten</h1>
        <p>Denver full-day kindergarten with play studios, allergy-aware snack runs, and tuition plans on one ERP — teachers and the front desk see the same child profile.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a classroom visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See kindergarten day</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sunnest offers kindergarten enrollment, play-studio rotations, early-care add-on, parent orientation, speech screening referrals, and summer kinder camp across Metro Denver.</p>
        <div class="grid-3">
            @foreach([
                ['kinder-enrollment','Kindergarten Enrollment','Full-year studio placement.','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['play-studio','Play Studio Rotation','Themed play blocks with materials log.','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['early-care','Early Care Add-On','7am drop-off with quiet start.','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Metro Denver families choose Sunnest</h2>
        <p class="lede">A kindergarten that documents allergies, nap routines, and learning play — not sticky notes on a clipboard.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Play with a daily rhythm</h3>
                <p>Morning meeting, studios, and outdoor blocks follow a posted rhythm parents can preview.</p>
            </div>
            <div class="panel">
                <h3>Allergy-safe snack runs</h3>
                <p>Snack lists and substitutions log on each child record before the pantry order ships.</p>
            </div>
            <div class="panel">
                <h3>Pickups without phone tag</h3>
                <p>Authorized pickup lists and early-release notes live in the portal.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sunnest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>96</strong> Enrolled pupils</div>
                    <div class="metric"><strong>$142k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>8</strong> Class seats open</div>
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
