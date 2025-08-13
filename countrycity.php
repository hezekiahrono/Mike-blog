 <div class="form-group">
                <label for="priority" class="form-label">Country*</label>
                <select
                    name="country_id"
                    id="country-dd"
                    class="form-select"
                    required >
                     @foreach($countries as $data)
                    <option value="{{$data->id}}">{{$data->name}}</option>
                @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="state-dd" class=form-label>City*</label>
                <select id="state-dd" name="city_id" class="form-select"></select>
            </div>
			
			<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
        $('#country-dd').change(function(event) {
            var idCountry = this.value;
            $('#state-dd').html('');
 
            $.ajax({
            url: "/api/fetch-city",
            type: 'POST',
            dataType: 'json',
            data: {country_id: idCountry,_token:"{{ csrf_token() }}"},
            success:function(response){
                $('#state-dd').html('<option value="">Select State</option>');
                $.each(response.cities,function(index, val){
                $('#state-dd').append('<option value="'+val.id+'"> '+val.name+' </option>')
                });
               
            }
            })
        });
        
        });
    </script>