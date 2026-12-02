@extends('layout.dosen')
@section('content')
<!-- card --->
<div class="w-full px-6 py-6 mx-auto">
  @foreach($laboratorium as $lab)
{{-- row 1 --}}
  <div class="relative w-full mb-6 mx-auto">

    <div class="relative flex flex-col flex-auto min-w-0 p-4 overflow-hidden break-words bg-white border-0 dark:bg-slate-850 dark:shadow-dark-xl shadow-3xl rounded-2xl bg-clip-border">
      <div class="flex flex-wrap -mx-3">

        <div class="flex-none w-auto max-w-full px-3 my-auto">
          <div class="h-full">
            <h4 id="dosen-{{$lab->nama_lab}}" class="mb-1 dark:text-white">Dosen Laboratorium {{$lab->nama_lab}}</h4>
            {{-- <p class="mb-0 font-semibold leading-normal dark:text-white dark:opacity-60 text-sm">Public Relations</p> --}}
          </div>
        </div>
    
      </div>
    </div>
  </div>
  {{-- end row 1 --}}

  {{-- row 1 table --}}
  <div class="flex flex-wrap -mx-3">
    <div class="flex-none w-full max-w-full px-3">
      <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 border-transparent border-solid shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
        <div class="p-6 pb-0 mb-0 border-b-0 border-b-solid rounded-t-2xl border-b-transparent">
          <h6 class="dark:text-white">Dosen Laboratorium {{$lab->nama_lab}}</h6>
        </div>
        <div class="flex-auto px-0 pt-0 pb-2">
          <div class="p-0 overflow-x-auto">
            <table class="items-center w-full mb-0 align-top border-collapse dark:border-white/40 text-slate-500">
              <thead class="align-bottom">
                <tr>
                  <th class="px-6 py-3 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse shadow-none dark:border-white/40 dark:text-white text-xxs border-b-solid tracking-none whitespace-nowrap text-slate-400 opacity-70">Nama Dosen</th>
                  <th class="px-6 py-3 pl-2 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse shadow-none dark:border-white/40 dark:text-white text-xxs border-b-solid tracking-none whitespace-nowrap text-slate-400 opacity-70">NIP</th>
                  <th class="px-6 py-3 pl-2 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse shadow-none dark:border-white/40 dark:text-white text-xxs border-b-solid tracking-none whitespace-nowrap text-slate-400 opacity-70">Email</th>
                  <th class="px-6 py-3 font-bold text-center uppercase align-middle bg-transparent border-b border-collapse shadow-none dark:border-white/40 dark:text-white text-xxs border-b-solid tracking-none whitespace-nowrap text-slate-400 opacity-70">Pendidikan Terakhir</th>
                  <th class="px-6 py-3 font-bold text-center uppercase align-middle bg-transparent border-b border-collapse shadow-none dark:border-white/40 dark:text-white text-xxs border-b-solid tracking-none whitespace-nowrap text-slate-400 opacity-70">Jabatan Terakhir</th>
                  <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-solid shadow-none dark:border-white/40 dark:text-white tracking-none whitespace-nowrap"></th>
                </tr>
              </thead>
              <tbody>
                {{-- @foreach ($lab->publikasi_lab as $publikasi) --}}
                @foreach($lab->dosen as $dosen)
                <tr>
                  <td class="p-2 align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                    <div class="flex px-2 py-1">
                      <div>
                        <img src={{ URL::asset("storage/$dosen->foto") }} class="inline-flex items-center justify-center mr-4 text-sm text-white transition-all duration-200 ease-in-out h-9 w-9 rounded-xl" alt="user1" />
                      </div>
                      <div class="flex flex-col justify-center">
                        {{-- <h6 class="mb-0 text-sm leading-normal dark:text-white">{{$publikasi->publikasi->judul_publikasi}}</h6> --}}
                        <h6 class="mb-0 text-sm leading-normal dark:text-white">{{$dosen->nama}}</h6>
                      </div>
                    </div>
                  </td>
                  <td class="p-2 align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                    {{-- <span class="text-xs font-semibold leading-tight dark:text-white dark:opacity-80 text-slate-400">{{$publikasi->publikasi->tanggal}}</span> --}}
                    <span class="text-xs font-semibold leading-tight dark:text-white dark:opacity-80 text-slate-400">{{$dosen->nip}}</span>
                  </td>
                  <td class="p-2 align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                    {{-- <span class="text-xs font-semibold leading-tight dark:text-white dark:opacity-80 text-slate-400">{{$publikasi->publikasi->tanggal}}</span> --}}
                    <span class="text-xs font-semibold leading-tight dark:text-white dark:opacity-80 text-slate-400">{{$dosen->email}}</span>
                  </td>
                  <td class="p-2 text-sm leading-normal text-center align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                    {{-- <p class="mb-0 text-xs font-semibold leading-tight dark:text-white dark:opacity-80">{{$publikasi->publikasi->link_scopus}}</p> --}}
                    <p class="mb-0 text-xs font-semibold leading-tight dark:text-white dark:opacity-80">{{$dosen->jenjang}},{{$dosen->universitas}}</p>
                  </td>
                  <td class="p-2 text-center align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                    {{-- <p class="mb-0 text-xs font-semibold leading-tight dark:text-white dark:opacity-80">{{$publikasi->publikasi->link_googleScholar}}</p> --}}
                    <p class="mb-0 text-xs font-semibold leading-tight dark:text-white dark:opacity-80">
                      @if($dosen->jabatanTerakhir)
                        {{ $dosen->jabatanTerakhir->jabatan->jabatan }}
                      @else
                          Tidak ada jabatan
                      @endif
                    </p>
                  </td>
                  
                  <td class="p-2 align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                    <form action="{{ route('dosendetail')}}" method="POST">
                      @csrf
                      <input type="hidden" name="id_dosen" value="{{$dosen->id}}">
                      <button>
                        <p class="text-xs font-semibold leading-tight dark:text-white dark:opacity-80 text-slate-400">
                           Detail 
                        </p>
                      </button>
                    </form>
                  </td>
                </tr>
                @endforeach
                {{-- @endforeach --}}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  {{-- end row 1 table --}}
  @endforeach
</div>
@endsection