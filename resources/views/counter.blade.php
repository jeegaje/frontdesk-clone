<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Service Counter</title>
    <link href="{{ asset('src/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('src/css/app-dark.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <section>
        {{-- start counter --}}
        <div class="container mt-5">
            <div class="d-flex justify-content-between">
                <div id="clock" class="fs-3 font-semibold">
                    <span id="hours"></span>
                    <span id="colon">:</span>
                    <span id="minutes"></span> WIB
                </div>
                <h2 class="text-center mb-5">FRONTDESK</h2>
                <div class="text-center mb-5 font-semibold fs-3">{{ $formattedDate }}</div>
            </div>
            <div class="row">
                @foreach ($users as $index => $item)
                <div class="col-6 col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="d-flex flex-column justify-content-center">
                                    <h3 class="text-muted font-semibold text-center mb-3" style="font-size: 50px">
                                        Counter {{ $index + 1 }}</h3>
                                    <h4 id="counter-op-{{ $item->id }}" class="font-extrabold text-center counter-class"
                                        style="font-size: 150px">
                                        @if ($count_op_1 && $item->id == $count_op_1->operator_id)
                                        {{ $count_op_1->token ?? '-' }}
                                        @elseif($count_op_2 && $item->id == $count_op_2->operator_id)
                                        {{ $count_op_2->token ?? '-' }}
                                        @else
                                        -
                                        @endif
                                    </h4>
                                    <h5 class="text-center font-semibold" style="font-size: 30px">Counter: <span
                                            class="font-bold">{{ $item->name }}</span>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                {{-- <div class="col-6 col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="d-flex flex-column justify-content-center">
                                    <h3 class="text-muted font-semibold text-center mb-3" style="font-size: 50px">
                                        Counter 2</h3>
                                    <h4 class="font-extrabold text-center" style="font-size: 150px">2</h4>
                                    <h5 class="text-center font-semibold" style="font-size: 30px">Counter: <span
                                            class="font-bold">{{ $users[1]->name }}</span>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
        {{-- end counter --}}

        {{-- start queue list --}}
        <div class="container">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">
                        Queue
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive pt-1">
                        <table id="activeQueue" class="table dataTable no-footer">
                            <thead>
                                <tr data-dt-order="disable">
                                    <th>No.</th>
                                    <th>Name</th>
                                    <th>Issue</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($queue_list as $item)
                                <tr>
                                    <td>{{ $item->token }}</td>
                                    <td>{{ $item->full_name }}</td>
                                    <td>{{ $item->problem->name }}</td>
                                    <td>
                                        @if ($item->status_id == 1)
                                        <span class="btn btn-primary">
                                            {{ $item->status->name }}
                                        </span>
                                        @elseif($item->status_id == 2)
                                        <span class="btn btn-success">
                                            {{ $item->status->name }}
                                        </span>
                                        @else
                                        <span class="btn btn-warning">
                                            {{ $item->status->name }}
                                        </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        {{-- end queue list --}}
    </section>

    <script src="{{ asset('src/js/jquery.min.js') }}"></script>
    <script>
        function clock() {
            const hoursEl = document.getElementById('hours');
            const minutesEl = document.getElementById('minutes');
            const colonEl = document.getElementById('colon');

            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');

            // Update jam dan menit
            hoursEl.textContent = hours;
            minutesEl.textContent = minutes;

            // Variabel statis untuk menyimpan state titik dua
            if (typeof clock.blinkColon === 'undefined') {
                clock.blinkColon = true;
            }

            // Atur visibilitas titik dua berdasarkan state
            colonEl.style.visibility = clock.blinkColon ? 'visible' : 'hidden';

            clock.blinkColon = !clock.blinkColon;
        }

        // Panggil fungsi pertama kali dan set interval untuk update setiap detik
        clock();
        setInterval(clock, 1000);


        // websocket event
        $(function() {

            function updateCounter() {
                $.ajax({
                    url: "{{ route('api.counter') }}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {

                        // Update Counter 1 dan Counter 2 berdasarkan response dari websocket
                        if (res.count_op_1) {
                            const op1 = res.count_op_1.operator_id

                            $('#counter-op-' + op1).text(res.count_op_1.token);
                        }

                        if (res.count_op_2) {
                            const op2 = res.count_op_2.operator_id
                            $('#counter-op-' + op2).text(res.count_op_2.token);
                        }

                        const tabelBody = $('#activeQueue tbody');
                        tabelBody.empty();

                        // Loop through the queue_list array in the response
                        if (Array.isArray(res.queue_list) && res.queue_list.length > 0) {
                            // Remove rows with status_id = 4 (delete these rows from the table)
                            res.queue_list.forEach(element => {
                                const existingRow = tabelBody.find(
                                    `tr[data-token="${element.token}"]`);
                                if (element.status_id === 4 && existingRow.length > 0) {
                                    existingRow.remove(); // remove row with status_id = 4
                                }
                            });

                            // Add or update remaining rows with status_id != 4
                            res.queue_list.forEach(element => {
                                const existingRow = tabelBody.find(
                                    `tr[data-token="${element.token}"]`);

                                if (element.status_id !== 4) {
                                    const row = `
                                        <tr data-token="${element.token}">
                                            <td>${element.token}</td>    
                                            <td>${element.full_name}</td>    
                                            <td>${element.problem.name}</td>    
                                            <td>
                                                <span class="btn ${element.status_id === 1 ? 'btn-primary' : element.status_id === 2 ? 'btn-success' : 'btn-warning'}">
                                                    ${element.status.name}
                                                </span>
                                            </td>    
                                        </tr>
                                    `;

                                    // If the row exists, replace it, otherwise append it
                                    if (existingRow.length > 0) {
                                        existingRow.replaceWith(row);
                                    } else {
                                        tabelBody.append(row);
                                    }
                                }
                            });
                        } else {
                            // If no queue_list data, clear the table body
                            tabelBody.empty();
                        }



                    },
                    error: function(xhr, status, err) {
                        console.error('err: ', err);
                    }
                });
            }



            Echo.channel('status.changed')
                .listen('ServiceStatusChanged', () => {
                    updateCounter();
                });
        })
    </script>

    <script src="{{ asset('src/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('src/js/dark.js') }}"></script>
</body>

</html>