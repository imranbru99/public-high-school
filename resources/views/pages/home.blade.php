@extends('layouts.app')

@section('title', 'Civicridge Public High School')
@section('meta_description', 'Civicridge connects open house admissions, district enrollment, ap and cte pathways, counseling session, and campus events on one ERP — so placement, conferences, and tuition stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Civicridge<br>Public</h1>
        <p>Civicridge connects open house admissions, district enrollment, ap and cte pathways, counseling session, and campus events on one ERP — so placement, conferences, and tuition stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an open house</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore public high programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Civicridge offers Open House Admissions, District Enrollment, AP and CTE Pathways, Counseling Session, Athletics Registration, and Campus Events across Madison, Sun Prairie, Middleton, Fitchburg & Dane County.</p>
        <div class="grid-3">
            @foreach([
                ['open-house-admissions','Open House Admissions','Clear next steps after the visit.','https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['district-enrollment','District Enrollment','Placement and tuition on one record.','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['ap-cte-pathways','AP and CTE Pathways','AP and CTE Pathways notes families can trust.','https://images.unsplash.com/photo-1571268908658-916d646f8f63?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Madison families choose Civicridge</h2>
        <p class="lede">A public high school that treats admissions, classroom placement, and parent updates as one enrollment — not scattered email threads.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions families can follow</h3>
                <p>Tour and intake checklists post to the guardian portal before placement decisions.</p>
            </div>
            <div class="panel">
                <h3>Classrooms tied to one pupil record</h3>
                <p>Faculty notes, conferences, and billing references the same enrollment timeline.</p>
            </div>
            <div class="panel">
                <h3>ERP-run front office</h3>
                <p>Tuition, care add-ons, and supply kits stay synchronized for office and teaching teams.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Civicridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>214</strong> Enrolled students</div>
                    <div class="metric"><strong>$312k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>18</strong> Open seats</div>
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
