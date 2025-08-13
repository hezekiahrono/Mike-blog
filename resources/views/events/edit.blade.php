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
             action="{{ url('events/'.$event->id.'/update') }}" 
        enctype="multipart/form-data"
        method="POST" >
		 @csrf
             @method('PUT')
            <!-- Title and Description -->
            <div class="form-header">
                <h2 class="form-title">Events Registration Form</h2>
                <p class="form-description"> All required fields are marked with *.
                </p>
            </div>

            <!-- Requester Information -->
             
             <div class="form-group">
                 <select name="country_id" id="countries" class="form-select" required>
                <label for="priority" class="form-label">Country*</label>
               @foreach($countries as $subject)
            @if(['country_id'] == $subject->id)
                <option value="{{ $subject->id }}" selected>{{$subject->name}}</option>
            @else
                <option value="{{ $subject->id }}" {{$subject->id == $event->id ? "" : 'selected'}}>{{$subject->name}}</option>
            @endif
        @endforeach
</select>
                
            </div>
            <div class="form-group">
                <select name="city_id" id="cities" class="form-select" required>
        <option value="">Select Plan</option>
        @foreach($cities as $plan)
            @if(['city_id'] == $plan->id)
                <option value="{{ $plan->id }}" selected>{{$plan->name}}</option>
            @else
                <option value="{{ $plan->id }}">{{$plan->name}}</option>
            @endif
        @endforeach
    </select>
            </div>
 <div class="form-group">
                <label for="address" class="form-label">Number of Tickets*</label>
                <input
                    type="number"
                    name="num_tickets"
                    value="{{$event->num_tickets}}" 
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
                      value="{{$event->title}}" 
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
                > {{$event->description}}</textarea>
            </div>

             <div class="form-group">
                <label for="address" class="form-label">Address*</label>
                <input
                    type="text"
                    name="address"
                     value="{{$event->address}}" 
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
                          
                           value="{{ $tag->id}}" @checked($event->hasTag($tag))>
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
                    value="{{$event->start_time}}"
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
                     value="{{$event->start_date}}"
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
                     value="{{$event->stop_date}}"
                    id="completion-date"
                    class="form-input"
                />
            </div>

            <!-- Attachments -->
            <div class="form-group">
                 <img src="{{ asset($event->image)}}" style="width:70px; height:70px;">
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>

    $(document).ready(function(){

        $("#countries").change(function(){

            var country_id = $(this).val();
            if(country_id == ""){
                $("#cities").html("<option value=''>Select Plan</option>");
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
                    $("#cities").html(html);
                }
            });

        });

    });

</script>

</html>
@endsection
@section('scripts')
@endsection