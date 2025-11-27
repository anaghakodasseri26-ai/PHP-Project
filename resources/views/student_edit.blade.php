<form action="{{ route('student_update') }}" method="post"> @csrf
  <label for="username">Name:</label><br>
  <input type="text" id="name" name="name"  value="{{ $table_row->name}}"  required><br><br>

  <label for="email">Email:</label><br>
  <input type="email" id="email" name="email" value="{{ $table_row->email}}" required>
  <br><br>
<input type="hidden" id="pri_key" name="pri_key" value="{{ $table_row->student_id}}" required>
  <input type="submit" value="Update">
</form>