@extends('web.layout.public')
@section('main')
<div class="container mt-5">
    <h1 class="text-center">About Us</h1>
    <div class="card mt-4">
        <div class="card-header">
            Problem We Are Trying to Address
        </div>
        <div class="card-body">
            <p>
                In today’s fast-paced digital landscape, user feedback is often scattered and difficult to gather efficiently.
                Many applications lack integrated channels for users to express their thoughts and experiences regarding specific features.
                This can lead to missed opportunities for improvement and lower user satisfaction.
            </p>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-header">
            Impact and Benefits
        </div>
        <div class="card-body">
            <p>
                Our feature review app empowers users to share their insights directly from within the app interface,
                streamlining the feedback process. This not only enhances user engagement but also provides businesses with
                valuable data to inform development decisions.
            </p>
            <ul>
                <li><strong>Increased User Satisfaction:</strong> By giving users a voice, satisfaction levels rise, leading to higher retention rates.</li>
                <li><strong>Improved Feature Development:</strong> Real-time feedback enables quicker iterations and enhancements based on user needs.</li>
                <li><strong>Data-Driven Decisions:</strong> Analyze user reviews to identify trends, leading to better strategic planning.</li>
                <li><strong>Key Metrics:</strong> Businesses can track metrics such as feedback volume, feature ratings, and user engagement levels to gauge success.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
