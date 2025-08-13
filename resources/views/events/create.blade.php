<html>
    @extends('dashboard.main')
    <head>
        <link  rel="stylesheet" href="{{asset('assets/css/forms.css')}}" />
@section('css')
@endsection
</head>
 @section('content')
<div class="main-container">
    <!-- Author: FormBold Team -->
    <!-- Learn More: https://formbold.com -->
    
    <div class="form-wrapper">
       

        <form
             action="{{ url('events/post') }}" 
        enctype="multipart/form-data"
        method="POST"
        >
            <!-- Title and Description -->
            <div class="form-header">
                <h2 class="form-title">Events Registration Form</h2>
                <p class="form-description"> All required fields are marked with *.
                </p>
            </div>

            <!-- Requester Information -->
              @csrf
            <div class="form-group">
                <label for="priority" class="form-label">Country*</label>
                <select name="country_id" id="subjects"   class="form-input">
                     @foreach($countries as $subject)
        <option value="{{ $subject->id }}">{{$subject->name}}</option>
        @endforeach
                </select>
            </div>
            <div class="form-group">
                <select name="city_id" id="plans"   class="form-input" required>
        <option value="">Select Plan</option>
    </select>
            </div>
 <div class="form-group">
                <label for="address" class="form-label">Number of Tickets*</label>
                <input
                    type="number"
                    name="num_tickets"
                    id="address"
                    class="form-input"
                    required
                />
            </div>

            <div class="form-group">
                <label for="title" class="form-label">Title*</label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    class="form-input"
                    required
                />
            </div>

             <div class="form-group">
                <label for="description" class="form-label">Description*</label>
                <textarea
                    name="description"
                    id="description"
                    rows="5"
                    class="form-textarea"
                    required
                ></textarea>
            </div>

             <div class="form-group">
                <label for="address" class="form-label">Address*</label>
                <input
                    type="text"
                    name="address"
                    id="address"
                    class="form-input"
                    required
                />
            </div>
             <div class="form-group">
                <label for="address" class="form-label">Tags*</label>
               <div class="mb-4 grid grid-cols-2 gap-4">
        @foreach($tags as $tag)
            <div class="w-1/2">
                <label class="text-xl text-gray-600">
                    <input type="checkbox" class="border-2 border-gray-300 p-2" name="tags[]"
                          
                           value="{{ $tag->id}}">
                    {{$tag->name}}
                </label>
            </div>
        @endforeach
    </div>
            </div>

            

            <!-- Timeline -->
             <div class="form-group">
                <label for="completion-date" class="form-label"
                    >Start Time </label
                >
                <input
                    type="time"
                    name="start_time"
                    id="completion-date"
                    class="form-input"
                />
            </div>
            <div class="form-group">
                <label for="completion-date" class="form-label"
                    >Start Date</label
                >
                <input
                    type="date"
                    name="start_date"
                    id="completion-date"
                    class="form-input"
                />
            </div>
             <div class="form-group">
                <label for="completion-date" class="form-label"
                    >End Date</label
                >
                <input
                    type="date"
                    name="stop_date"
                    id="completion-date"
                    class="form-input"
                />
            </div>

            <!-- Attachments -->
            <div class="form-group">
                <label for="attachments" class="form-label"
                    >Upload Supporting Files</label
                >
                <input
                    type="file"
                    name="image"
                    id="attachments"
                    accept=".pdf,.jpg,.jpeg,.png,.docx"
                    class="form-input"
                />
            </div>

            <!-- Acknowledgment / Consent -->
            <div class="consent-group">
                <input
                    type="checkbox"
                    id="acknowledgment"
                    class="form-checkbox"
                    required
                />
                <label for="acknowledgment" class="consent-label">
                    I confirm the above information is accurate and required for
                    official processing.
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">Submit Request</button>
        </form>
    </div>
</div>
 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>

    $(document).ready(function(){

        $("#subjects").change(function(){

            var country_id = $(this).val();
            if(country_id == ""){
                $("#plans").html("<option value=''>Select Plan</option>");
            }

            $.ajax({
                url:"/get-plans/"+country_id,
                type:"GET",
                success:function(data){
                    var cities = data.cities;
                    var html = "<option value=''>Select Plan</option>";
                    for(let i =0;i<cities.length;i++){
                        html += `
                        <option value="`+cities[i]['id']+`">`+cities[i]['name']+`</option>
                        `;
                    }
                    $("#plans").html(html);
                }
            });

        });

    });

</script>
</html>
@endsection
@section('scripts')
@endsection