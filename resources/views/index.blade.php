@extends('layout.main')
@section('content')

<!-- cards -->
<div class="h-full w-full px-6 py-6 mx-auto">
    <!-- cards row 1 -->
    <div class="flex flex-wrap mt-6 -mx-3">
      <div class="w-full max-w-full px-3 mt-0 mb-6 lg:mb-0 lg:w-5/12 lg:flex-none">
        <div class="border-black/12.5 dark:bg-slate-850 dark:shadow-dark-xl shadow-xl relative z-20 flex items-center justify-center min-w-0 flex-col break-words rounded-2xl border-0 border-solid bg-white bg-clip-border">
          <div class="flex flex-auto w-full p-4">
            <form action="{{ route('lab')}}" method="POST" class="flex w-full">
              @csrf
              <input type="hidden" name="id_lab" value="3">
              <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl flex items-center justify-center flex-grow">
                  <span class="text-xl">Lab. Teknologi Informasi dan Aplikasi</span>
              </button>
            </form>
          </div>
      </div>
      </div>
      <div class="w-full max-w-full px-3 mt-0 mb-6 lg:mb-0 lg:w-5/12 lg:flex-none">
        <div class="border-black/12.5 dark:bg-slate-850 dark:shadow-dark-xl shadow-xl relative z-20 flex items-center justify-center min-w-0 flex-col break-words rounded-2xl border-0 border-solid bg-white bg-clip-border">
            <div class="flex flex-auto w-full p-4">
              <form action="{{ route('lab')}}" method="POST" class="flex w-full">
                @csrf
                <input type="hidden" name="id_lab" value="4">
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl flex items-center justify-center flex-grow">
                    <span class="text-xl">Lab. Common Computing</span>
                </button>
              </form>
            </div>
        </div>
      </div>
    </div>
    {{-- end card row 1 --}}

    <!-- cards row 2 -->
    <div class="flex flex-wrap mt-6 -mx-3">

      <div class="w-full max-w-full px-3 mt-0 mb-6 lg:mb-0 lg:w-5/12 lg:flex-none">
        <div class="border-black/12.5 dark:bg-slate-850 dark:shadow-dark-xl shadow-xl relative z-20 flex items-center justify-center min-w-0 flex-col break-words rounded-2xl border-0 border-solid bg-white bg-clip-border">
          <div class="flex flex-auto w-full p-4">
            <form action="{{ route('lab')}}" method="POST" class="flex w-full">
              @csrf
              <input type="hidden" name="id_lab" value="5">
              <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl flex items-center justify-center flex-grow">
                  <span class="text-xl">Lab. Multimedia Computing</span>
              </button>
            </form>
          </div>
      </div>
      </div>
      <div class="w-full max-w-full px-3 mt-0 mb-6 lg:mb-0 lg:w-5/12 lg:flex-none">
        <div class="border-black/12.5 dark:bg-slate-850 dark:shadow-dark-xl shadow-xl relative z-20 flex items-center justify-center min-w-0 flex-col break-words rounded-2xl border-0 border-solid bg-white bg-clip-border">
            <div class="flex flex-auto w-full p-4">
              <form action="{{ route('lab')}}" method="POST" class="flex w-full">
                @csrf
                <input type="hidden" name="id_lab" value="6">
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl flex items-center justify-center flex-grow">
                    <span class="text-xl">Lab. Sistem Terdistribusi</span>
                </button>
              </form>
            </div>
        </div>
      </div>
    </div>
    {{-- end card row 2 --}}

    <!-- cards row 3 -->
    {{-- <div class="flex flex-wrap mt-6 -mx-3">

      <div class="w-full max-w-full px-3 mt-0 mb-6 lg:mb-0 lg:w-5/12 lg:flex-none">
        <div class="border-black/12.5 dark:bg-slate-850 dark:shadow-dark-xl shadow-xl relative z-20 flex items-center justify-center min-w-0 flex-col break-words rounded-2xl border-0 border-solid bg-white bg-clip-border">
          <div class="flex flex-auto w-full p-4">
              <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl flex items-center justify-center flex-grow">
                  <span class="text-xl">Laboratorium Riset</span>
              </button>
          </div>
      </div>
      </div>
      <div class="w-full max-w-full px-3 mt-0 mb-6 lg:mb-0 lg:w-5/12 lg:flex-none">
        <div class="border-black/12.5 dark:bg-slate-850 dark:shadow-dark-xl shadow-xl relative z-20 flex items-center justify-center min-w-0 flex-col break-words rounded-2xl border-0 border-solid bg-white bg-clip-border">
            <div class="flex flex-auto w-full p-4">
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl flex items-center justify-center flex-grow">
                    <span class="text-xl">Laboratorium Computational</span>
                </button>
            </div>
        </div>
      </div>
    </div> --}}
    {{-- end card row 3 --}}
  </div>
  <!-- end cards -->

@endsection