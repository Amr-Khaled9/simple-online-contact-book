@extends('layouts.app_contact_layout')



@section('css')



@endsection

@section('contant')
    <section id="edit" class="section">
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
        <h2> Edit Contact</h2>
        <div class="form-container">

            </form>
            <form action="{{ route('contacts.update', $contact->id) }}" method="POST">
                @csrf
                @method('PUT')

                <input type="text" name="name" value="{{ old('name', $contact->name) }}" required>
                <input type="email" name="email" value="{{ old('email', $contact->email) }}" required>
                <input type="text" name="phone" value="{{ old('contact', $contact->phone) }}" required>

                <button type="submit">Update</button>
            </form>
        </div>
    </section>

@endsection



@section('script')
@endsection
