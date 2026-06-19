<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th>Program Studi</th>
        @foreach($criteria as $criterion)
          <th class="text-end">{{ $criterion }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @foreach($rows as $id => $row)
        <tr>
          <td>{{ $prodis[$id]->nama_prodi ?? 'Prodi #'.$id }}</td>
          @foreach($row as $value)
            <td class="text-end">{{ $formatNumber($value) }}</td>
          @endforeach
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
