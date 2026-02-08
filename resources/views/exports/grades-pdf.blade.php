<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <title>{{ $title }}</title>
    <style>
      * {
        box-sizing: border-box;
      }
      body {
        font-family: "DejaVu Sans", sans-serif;
        font-size: 11px;
        color: #111827;
        margin: 0;
        padding: 24px;
      }
      h1 {
        font-size: 18px;
        margin: 0 0 6px 0;
      }
      .meta {
        font-size: 10px;
        color: #6b7280;
        margin-bottom: 16px;
      }
      table {
        width: 100%;
        border-collapse: collapse;
      }
      th,
      td {
        border: 1px solid #e5e7eb;
        padding: 6px 8px;
        text-align: left;
        vertical-align: top;
        word-break: break-word;
      }
      th {
        background: #f3f4f6;
        font-weight: 700;
      }
      .status-graded {
        color: #047857;
        font-weight: 600;
      }
      .status-pending {
        color: #b45309;
        font-weight: 600;
      }
    </style>
  </head>
  <body>
    <h1>{{ $title }}</h1>
    <div class="meta">Сформировано: {{ $generatedAt }}</div>
    <table>
      <thead>
        <tr>
          @foreach ($headers as $label)
            <th>{{ $label }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @forelse ($rows as $row)
          <tr>
            @foreach ($columns as $key)
              @php
                $value = $row[$key] ?? '';
              @endphp
              @if ($key === 'status')
                <td class="{{ $value === 'graded' ? 'status-graded' : 'status-pending' }}">
                  {{ $value === 'graded' ? 'Оценено' : 'Ожидает' }}
                </td>
              @else
                <td>{{ $value }}</td>
              @endif
            @endforeach
          </tr>
        @empty
          <tr>
            <td colspan="{{ count($columns) }}">Нет данных для экспорта</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </body>
</html>
