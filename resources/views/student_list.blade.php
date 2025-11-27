<!DOCTYPE html>
<html>
<head>s
<title>Basic HTML Table</title>
<style>
  table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
  }
  th, td {
    padding: 8px;
    text-align: left;
  }
</style>
</head>
<body>

<h1>Example Table</h1>
<a href="{{ route('student_form')}}"> Go</a>

<table>
  <tr>
    <th>Name</th>
    <th>email</th>
    <th>action</th>
  
  </tr>
   @foreach($table_array as $row) 
   <td>{{$row->name}}</td>
      <td>{{$row->email}}</td>
     <td><a href="{{ route('student_edit', ['id' => $row->student_id])}}">Edit</a></td>
     <td><a href="{{route('student_delete', ['id' =>$row->student_id])}}"> Delete </a></td>
  </tr> @endforeach

</table>

</body>
</html>