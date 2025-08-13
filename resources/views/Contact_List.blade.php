<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>Contact Management</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        #contactsTable.dataTable th,
        #contactsTable.dataTable td {
            padding: 6px 8px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 4px 8px;
            font-size: 13px;
        }

        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length {
            font-size: 13px;
        }
    </style>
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
        @if (session('fail'))
            <div style="background: #da0101; color: #000000; padding: 10px; border-radius: 5px; margin-bottom: 10px;">
                {{ session('fail') }}
            </div>
        @endif

    </header>

    <section id="contacts" class="section">
        <h2>Contact List</h2>

        <table id="contactsTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $contact)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->phone }}</td>
                        <td>
                            <a href="{{ route('contacts.edit', $contact->id) }}" class="btn">Edit</a>
                            <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn delete"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">No contacts found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 20px; text-align:center;">
            {{ $contacts->links() }}
        </div>
    </section>



    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="js/script.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        // Simple dropdown toggle
        $(document).ready(function() {
            $('#contactsTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                lengthChange: false,
                pageLength: 10,
                language: {
                    search: "Search:"
                },
                pagingType: 'simple_numbers',
                dom: 'frtip'
            });
        });
    </script>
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
