<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>Contact Management</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>

    <div id="particles-js"></div>

    <header>
        <nav>
            <ul>
                <li><a href="/dashboard">Home</a></li>
                <li><a href="{{ route('contacts.index') }}">Contact List</a></li>
                <li><a href="/add_contact">Add Contact</a></li>

                @auth
                    <!-- Dropdown Menu -->
                    <li style="position: relative;">
                        <a href="#" id="userMenuToggle">{{ Auth::user()->name }} ▼</a>
                        <ul id="userMenu"
                            style="display:none; position:absolute; background:rgba(0,0,0,0.9); padding:10px; border-radius:5px; list-style:none; top:30px; right:0; min-width:150px;">
                            <li><a href="{{ route('profile.edit') }}"
                                    style="color:white; display:block; padding:5px 10px;">Profile</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        style="background:none; border:none; color:white; padding:5px 10px; cursor:pointer; width:100%; text-align:left;">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </nav>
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
    </header>

    <section id="edit" class="section">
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


    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        // Simple dropdown toggle
        document.addEventListener("DOMContentLoaded", function() {
            const toggle = document.getElementById('userMenuToggle');
            const menu = document.getElementById('userMenu');
            if (toggle) {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
                });
            }
        });
    </script>
</body>

</html>
