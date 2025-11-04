<!-- Sidebar -->
<div class="flex h-auto">
  <div class="w-64 bg-gray-800 text-white p-4 flex flex-col">
    <h3 class="text-lg font-semibold mb-4 w-full text-center">Menu</h3>
    <ul>
      <li class="mb-2">
        <a href="/dashboard" class="block px-4 py-2 rounded hover:bg-gray-700">Dashboard</a>
      </li>
      <li class="mb-2">
        <a href="{{ url('guru') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Guru</a>
      </li>
      <li class="mb-2">
        <a href="{{ url('pelajaran') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Pelajaran</a>
      </li>
      <li class="mb-2">
        <a href="{{ url('siswa') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Siswa</a>
      </li>
      <li class="mb-2">
        <a href="{{ url('nilai') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Nilai</a>
      </li>
      <li class="mb-2 relative">
      </li>
    </ul>
  </div>
</div>
<script>
  function toggleDropdown(id) {
    var submenu = document.getElementById(id);
    submenu.classList.toggle('hidden');
  }
</script>