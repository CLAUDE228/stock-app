<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>Liste des ventes</title>
    <style>
      table {
        width: 100%;
        border-collapse: collapse;
      }
      th,
      td {
        border: 1px solid #333;
        padding: 8px;
      }
      th {
        background: #f0f0f0;
      }
    </style>
  </head>
  <body>
    <h1>Liste des ventes</h1>

    <table>
      <tr>
        <th>ID</th>
        <th>Total</th>
      </tr>

      @foreach($sales as $sale)
        <tr>
          <td>{{ $sale->id }}</td>
          <td>{{ $sale->total_price }}</td>
        </tr>
      @endforeach
    </table>
  </body>
</html>
