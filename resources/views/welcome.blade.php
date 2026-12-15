<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content=
          "width=device-width, initial-scale=1">
    <link href=
"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <title>Eve</title>
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-success text-center">
            Event details
        </h1>
       <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
             Launch demo modal
       </button>
        <table class="table table-hover">
            <thead>
                <tr>
                <th scope="col">ID</th>
                <th scope="col">Event Name</th>
                <th scope="col">Start Date</th>
                <th scope="col">End Date</th>
                <th scope="col">Is Recurring</th>
                <th scope="col">Recurring Type</th>
                <th scope="col">Created At</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody id="event-list">
                <tr>
                <!-- <th scope="row">1</th>
                <td>Weekly Team Standup</td>
                <td>2026-12-14</td>
                <td>2026-12-14</td>
                <td><span class="badge bg-success">Yes</span></td>
                <td>Weekly</td>
                <td>2026-12-01 09:30:00</td>
                <td>
                    <button type="button" class="btn btn-sm btn-primary">Edit</button>
                    <button type="button" class="btn btn-sm btn-danger">Delete</button>
                </td>
                </tr>
                <tr>
                <th scope="row">2</th>
                <td>Annual Product Launch</td>
                <td>2026-12-20</td>
                <td>2026-12-22</td>
                <td><span class="badge bg-secondary">No</span></td>
                <td>-</td>
                <td>2026-12-05 14:15:00</td>
                <td>
                    <button type="button" class="btn btn-sm btn-primary">Edit</button>
                    <button type="button" class="btn btn-sm btn-danger">Delete</button>
                </td>
                </tr>
                <tr>
                <th scope="row">3</th>
                <td>Monthly Billing Review</td>
                <td>2026-12-31</td>
                <td>2026-12-31</td>
                <td><span class="badge bg-success">Yes</span></td>
                <td>Monthly</td>
                <td>2026-12-10 11:00:00</td>
                <td>
                    <button type="button" class="btn btn-sm btn-primary">Edit</button>
                    <button type="button" class="btn btn-sm btn-danger">Delete</button>
                </td>
                </tr> -->
            </tbody>
        </table>

         <!-- Data Loader -->
        <div class="auto-load text-center" style="display: none;">
            <svg version="1.1" id="L9" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                x="0px" y="0px" height="60" viewBox="0 0 100 100" enable-background="new 0 0 0 0" xml:space="preserve">
                <path fill="#000"
                    d="M73,50c0-12.7-10.3-23-23-23S27,37.3,27,50 M30.9,50c0-10.5,8.5-19.1,19.1-19.1S69.1,39.5,69.1,50">
                    <animateTransform attributeName="transform" attributeType="XML" type="rotate" dur="1s"
                        from="0 50 50" to="360 50 50" repeatCount="indefinite" />
                </path>
            </svg>
        </div>


        <!-- Add Events Modal -->
                <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add Events</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Event Name</label>
                            <input type="email" class="form-control"
                                placeholder="enter event name">
                        </div>
                        <div class="form-group">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date">
                        </div>
                        <label>Is Recurring?</label><br/>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="is_recurring" id="recurringYes" value="1">
                            <label class="form-check-label" for="recurringYes">Yes</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="is_recurring" id="recurringNo" value="0" checked>
                            <label class="form-check-label" for="recurringNo">No</label>
                        </div>

                        <div class="form-group mt-2 d-none" id="recurring_type_wrapper">
                            <label>Recurring Type</label>
                            <select class="form-control" id="recurring_type">
                                <option value="">Select Recurring Type</option>
                                <option value="Daily">Daily</option>
                                <option value="Weekly">Weekly</option>
                                <option value="Monthly">Monthly</option>
                            </select>
                        </div>
                        <div class="form-group mt-2 d-none " id="select_week_days">
                            <label> Select Weekdays </label><br/>
                            @foreach ( ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day )
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input day-checkbox" type="checkbox" id="check{{ $day }}" name="recurring_weekdays[]" value="{{ $day }}">
                                    <label class="form-check-label" for="check{{ $day }}">{{ $day }}</label>
                                </div>                                
                            @endforeach
                            

                            {{-- <div class="form-check form-check-inline">
                                <input class="form-check-input day-checkbox" type="checkbox" id="checkTue" name="days[]" value="Tue">
                                <label class="form-check-label" for="checkTue">Tue</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input day-checkbox" type="checkbox" id="checkWed" name="days[]" value="Wed">
                                <label class="form-check-label" for="checkWed">Wed</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input day-checkbox" type="checkbox" id="checkThu" name="days[]" value="Thu">
                                <label class="form-check-label" for="checkThu">Thu</label>
                            </div>
                            <br/>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input day-checkbox" type="checkbox" id="checkFri" name="days[]" value="Fri">
                                <label class="form-check-label" for="checkFri">Fri</label>
                            </div>
                            
                            <div class="form-check form-check-inline">
                                <input class="form-check-input day-checkbox" type="checkbox" id="checkSat" name="days[]" value="Sat">
                                <label class="form-check-label" for="checkSat">Sat</label>
                            </div>
                            
                            <div class="form-check form-check-inline">
                                <input class="form-check-input day-checkbox" type="checkbox" id="checkSun" name="days[]" value="Sun">
                                <label class="form-check-label" for="checkSun">Sun</label>
                            </div> --}}
                        </div>
                        <div class="form-group d-none" id="end_date_wrap">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>


    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://code.jquery.com/jquery-4.1.0.min.js"></script>
    <!-- <script>
      $(document).ready(function() {
             var ENDPOINT = "{{ route('events.index') }}";
             loadAllEvents();

            function loadAllEvents(){
                 $.ajax({
                    url: ENDPOINT,
                    type: 'GET',
                    datatype: 'json',
                    beforeSend: function(){
                         $('.auto-load').show();

                    },
                    success:function (response) {



                    }



                 })

            }

      });

    </script> -->

<script>
        $(document).ready(function() {
            var ENDPOINT = "{{ route('events.index') }}";
            var page = 1;
            var isLoading = false;
            var hasMorePages = true;

            loadAllEvents();

         // Load more records on window scroll
            $(window).on('scroll', function () {

                if (
                    !isLoading &&
                    hasMorePages &&
                    $(window).scrollTop() + $(window).height() >=
                    $(document).height() - 100
                ) {
                    loadAllEvents();
                }

            });

            function loadAllEvents() {
                if (isLoading || !hasMorePages) {
                 return;
                }

                isLoading = true;

                $.ajax({

                    url: ENDPOINT + "?page=" + page,
                    type: 'GET',
                    dataType: 'json',

                    beforeSend: function() {
                        $('.auto-load').show();
                    },

                    success: function(response) {

                        let rows = '';

                        if (response.data.length > 0) {

                            $.each(response.data, function(index, event) {

                                let recurring = event.is_recurring
                                    ? '<span class="badge bg-success">Yes</span>'
                                    : '<span class="badge bg-secondary">No</span>';

                                rows += `
                                    <tr>
                                        <td>${event.id}</td>

                                        <td>${escapeHtml(event.event_name)}</td>

                                        <td>${event.start_date ?? '-'}</td>

                                        <td>${event.end_date ?? '-'}</td>

                                        <td>${recurring}</td>

                                        <td>${event.recurring_type ?? '-'}</td>

                                        <td>${event.created_at ?? '-'}</td>

                                        <td>
                                            <button type="button"
                                                class="btn btn-sm btn-primary edit-event"
                                                data-id="${event.id}">
                                                Edit
                                            </button>

                                            <button type="button"
                                                class="btn btn-sm btn-danger delete-event"
                                                data-id="${event.id}">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                `;

                            });

                            $('#event-list').append(rows);

                            $('#no-records').hide();
                             // Move to next page only after successful response
                             page++;

                        } else {

                                 // Show no records only if the first page is empty
                                if (page === 1) {
                                    $('#no-records').show();
                                }

                                hasMorePages = false;

                        }

                            // Check Laravel pagination response
                            if (response.next_page_url === null) {
                                hasMorePages = false;
                            }



                    },

                    error: function(xhr, status, error) {

                        console.log('Error:', error);

                        console.log(xhr.responseText);

                        alert('Unable to fetch events.');

                    },

                    complete: function () {
                        isLoading = false;
                        $('.auto-load').hide();
                    }

                });

            }

            // Safely display text received from the API
            function escapeHtml(value) {

                return $('<div>').text(value).html();

            }

        });


        // $("#recurring_type").change(function () {
        //    // alert($(this).val());

        //     $( $(this).val() ).modal('show');
        // })

        $('input[name="is_recurring"]').on('change',function (){
            if($(this).val() == "1"){
                $('#recurring_type_wrapper').removeClass('d-none');
                $('#end_date_wrap').removeClass('d-none');
            }else {
                $('#recurring_type_wrapper').addClass('d-none');
                $('#recurring_type').val("");
                $('#end_date_wrap').addClass('d-none');
                $('#end_date').val("");
                $('#select_week_days').addClass("d-none");
                $('.day-checkbox').prop('checked', false);
            }  
        });

        $('#recurring_type').on('change',function() {
            if($(this).val() == "Daily") {
                $('#select_week_days').addClass("d-none");
                $('.day-checkbox').prop('checked', false);
            }else if ($(this).val() == "Weekly") {
                $('#select_week_days').removeClass("d-none");
                console.log("weekly............",  $(this).val());
            }else {
                $('#select_week_days').addClass("d-none");
                $('.day-checkbox').prop('checked', false);
                console.log("monyhly............",  $(this).val());
            }
        })


    </script>


</body>

</html>
