@extends('layouts.app_contact_layout')



@section('css')



@endsection

@section('contant')

                @if (session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 10px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 10px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    <section id="add" class="section">

        <h2>Add New Contact</h2>
        <div class="form-container">
            <form action="{{ route('contacts.store') }}" method="POST" autocomplete="off">
                @csrf
                <input type="text" id="addName" name="name" placeholder="Full Name" required>
                <input type="email" id="addEmail" name="email" placeholder="Email Address" required>
                <input type="text" name="phone" placeholder="Add Phone" required>
                <button type="submit">Save</button>
            </form>
        </div>
    </section>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
@endsection
