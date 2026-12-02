@extends('layouts.app')

@section('title', 'Parishforum')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Parishforum</h1>
        <p>Parishforum keeps a thread, the ministry it belongs to, and whether a moderator has closed the conversation.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Forum</a></div>
        <ul><li><strong>Thread</strong> — recorded on each forum row.</li><li><strong>Opened</strong> — recorded on each forum row.</li><li><strong>Ministry</strong> — recorded on each forum row.</li><li><strong>Author</strong> — recorded on each forum row.</li><li><strong>Closed</strong> — recorded on each forum row.</li><li><strong>Replies</strong> — recorded on each forum row.</li><li><strong>Moderator note</strong> — recorded on each forum row.</li></ul>
    </div>
</section>
@endsection
