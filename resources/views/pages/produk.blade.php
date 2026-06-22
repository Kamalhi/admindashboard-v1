@extends('layouts')

@section('title', 'Produk')

@section('content')
    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
            <span onclick="this.parentElement.remove()" style="cursor:pointer; float:right; font-weight:bold;">&times;</span>
        </div>
    @endif
    <div class="produk">
        <div class="wrapper-daftar-produk">
            <div class="produk-header">
                <div class="produk-title">
                    <h1>Daftar Produk</h1>
                </div>
                <div class="produk-fitur">
                    <div class="kategori-dropdown">
                        <div class="dropdown-selected">
                            <span class="selected-text">Pilih Kategori</span>
                            <i class="bx bx-chevron-down"></i>
                        </div>
                        <div class="dropdown-container">
                            <div class="dropdown-option">
                                <input type="radio" name="kategori" class="radio" id="all">
                                <label for="all">Semua Kategori</label>
                            </div>
                            <div class="dropdown-option">
                                <input type="radio" name="kategori" class="radio" id="rem">
                                <label for="rem">Rem</label>
                            </div>
                            <div class="dropdown-option">
                                <input type="radio" name="kategori" class="radio" id="transmisi">
                                <label for="transmisi">Transmisi</label>
                            </div>
                            <div class="dropdown-option">
                                <input type="radio" name="kategori" class="radio" id="oli-filter">
                                <label for="oli-filter">Oli & Filter</label>
                            </div>
                            <div class="dropdown-option">
                                <input type="radio" name="kategori" class="radio" id="pengapian">
                                <label for="pengapian">Pengapian</label>
                            </div>
                            <div class="dropdown-option">
                                <input type="radio" name="kategori" class="radio" id="aksesoris">
                                <label for="aksesoris">Aksesoris</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="produk-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>nama produk</th>
                            <th>kode</th>
                            <th>kategori</th>
                            <th>stok</th>
                            <th>harga jual</th>
                            <th>aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $produk)
                            <tr>
                                <td>{{ $produk->nama }}</td>
                                <td>{{ $produk->kode }}</td>
                                <td>{{ ucfirst($produk->kategori) }}</td>
                                <td>{{ ucfirst($produk->status_stok) }}</td>
                                <td>{{ number_format($produk->harga_jual, 0, ',', '.') }}</td>
                                <td>
                                    <div class="btn-table">
                                        <button type="button" class="btn-table-edit"
                                            onclick="document.getElementById('modal-edit-{{ $produk->id }}').classList.add('show')">
                                            <i class="bx bx-edit"></i>
                                        </button>
                                        <button type="button" class="btn-table-delete"
                                            data-action="{{ route('produk.destroy', $produk) }}"
                                            data-nama="{{ $produk->nama }}" onclick="openDeleteModal(this)">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                        {{-- <form action="{{ route('produk.destroy', $produk) }}" method="POST"
                                            style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-table-delete">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form> --}}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-empty">Mohon maaf, belum ada
                                    data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Modal Edit --}}
            @foreach ($products as $produk)
                <div class="modal-overlay" id="modal-edit-{{ $produk->id }}">
                    <div class="modal-wrap">
                        <span class="modal-close"
                            onclick="document.getElementById('modal-edit-{{ $produk->id }}').classList.remove('show')">&times;</span>
                        <h2>Edit Produk</h2>
                        <form action="{{ route('produk.update', $produk) }}" method="POST" class="form-edit-produk">
                            @csrf
                            @method('PUT')

                            <div class="modal-nama">
                                <label for="nama">Nama Produk</label>
                                <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}">
                            </div>
                            <div class="group-kode-satuan">
                                <div class="modal-kode">
                                    <label for="kode">Kode</label>
                                    <input type="text" name="kode" value="{{ old('kode', $produk->kode) }}">
                                </div>
                                <div class="modal-satuan">
                                    <label for="">Satuan</label>
                                    <select name="satuan" id="">
                                        <option value="pcs" @selected($produk->satuan == 'pcs')>pcs</option>
                                        <option value="set" @selected($produk->satuan == 'set')>set</option>
                                        <option value="liter" @selected($produk->satuan == 'liter')>liter</option>
                                    </select>
                                </div>
                            </div>
                            <div class="group-kategori-stok">
                                <div class="modal-kategori">
                                    <label for="">Kategori</label>
                                    <select name="kategori" id="">
                                        <option value="rem" @selected($produk->kategori == 'rem')>Rem</option>
                                        <option value="transmisi" @selected($produk->kategori == 'transmisi')>Transmisi</option>
                                        <option value="oli" @selected($produk->kategori == 'oli')>Oli & Filter</option>
                                        <option value="pengapian" @selected($produk->kategori == 'pengapian')>Pengapian</option>
                                        <option value="aksesoris" @selected($produk->kategori == 'aksesoris')>Aksesoris</option>
                                    </select>
                                </div>
                                <div class="modal-stok">
                                    <label for="">Stok</label>
                                    <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}"
                                        min="0">
                                </div>
                            </div>
                            <div class="group-harga">
                                <div class="modal-hbeli">
                                    <label for="">Harga Beli</label>
                                    <input type="text" name="harga_beli" class="harga-edit-input harga-input"
                                        value="{{ old('harga_beli', $produk->harga_beli) }}">
                                </div>
                                <div class="modal-hjual">
                                    <label for="">Harga Jual</label>
                                    <input type="text" name="harga_jual" class="harga-edit-input harga-input"
                                        value="{{ old('harga_jual', $produk->harga_jual) }}">
                                </div>
                            </div>
                            <button type="submit" class="submit-update">Update</button>
                        </form>
                    </div>
                </div>
            @endforeach
            {{-- END MODAL EDIT --}}
            {{-- MODAL DELETE --}}
            <div id="modal-delete" class="modal-overlay" onclick="if(event.target===this) closeDeleteModal()">
                <div class="modal-wrap delete">
                    <div class="modal-delete-header">
                        <div class="modal-delete-icon">
                            <i class="bx bx-trash"></i>
                        </div>
                        <div class="modal-delete-text">
                            <p class="modal-delete-title">Hapus produk?</p>
                            <p class="modal-delete-sub">Aksi ini tidak bisa dibatalkan.</p>
                        </div>
                    </div>

                    <p class="modal-delete-desc">
                        Produk <strong id="deleteNama"></strong> akan dihapus secara permanen.
                    </p>

                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-delete-actions">
                            <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
                            <button type="submit" class="btn-table-delete">Ya, hapus</button>
                        </div>
                    </form>

                </div>
            </div>
            {{-- END MODAL DELETE --}}
        </div>
        <div class="tambah-produk">
            <span>Tambah Produk</span>
            <form action="{{ route('produk.store') }}" method="POST" class="form-tambah">
                @csrf
                <div class="form-tambah-row1">
                    <label for="namaproduk">Nama Produk</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                        placeholder="ex: Kampas Rem Honda BeAT 2018...">
                    @error('nama')
                        <small>{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-tambah-row2">
                    <div class="kode-barang">
                        <label for="kode">Kode Barang</label>
                        <input type="text" name="kode" id="kode" value="{{ old('kode') }}"
                            placeholder="ex: KR-001">
                        @error('kode')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="satuan-barang">
                        <label for="satuan">Satuan</label>
                        <select name="satuan" id="satuan">
                            <option value="pcs">pcs</option>
                            <option value="set">set</option>
                            <option value="liter">liter</option>
                        </select>
                    </div>
                </div>
                <div class="form-tambah-row3">
                    <div class="tambah-kategori">
                        <label for="kategori">Kategori</label>
                        <select name="kategori" id="kategori">
                            <option value="rem">Rem</option>
                            <option value="transmisi">Transmisi</option>
                            <option value="oli">Oli & Filter</option>
                            <option value="pengapian">Pengapian</option>
                            <option value="aksesoris">Aksesoris</option>
                        </select>
                    </div>
                    <div class="jumlah-stok">
                        <label for="jumlahstok">Jumlah Barang</label>
                        <input type="numbe" name="stok" value="{{ old('stok') }}" id="stok"
                            placeholder="0" min="0">
                        @error('stok')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="form-tambah-row4">
                    <div class="harga-beli">
                        <label for="hbeli">Harga Beli</label>
                        <input type="text" name="harga_beli" id="hbeli" class="harga-input"
                            value="{{ old('harga_beli') }}" placeholder="10.000">
                        @error('harga_beli')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="harga-jual">
                        <label for="hjual">Harga Jual</label>
                        <input type="text" name="harga_jual" id="hjual" class="harga-input"
                            value="{{ old('harga_jual') }}" placeholder="15.000">
                        @error('harga_jual')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="form-tambah-row5">
                    <button type="reset" class="reset-produk">Reset</button>
                    <button type="submit" class="tambah-produk">Tambah</button>
                </div>
            </form>
        </div>
    </div>

@endsection
