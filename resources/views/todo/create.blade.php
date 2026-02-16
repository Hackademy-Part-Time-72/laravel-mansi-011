  <x-app>
      <div class="container mt-5">
          <h1>Inserisci un nuovo Task</h1>
          <form action="{{ route('todo.store') }}" method="POST">
              @csrf
              <div class="mb-3">
                  <label for="formControl1" class="form-label">Titolo Attività</label>
                  <input type="title" value="{{ old('title') }}" class="form-control" id="formControl1"
                      placeholder="Inserisci un titolo" name="title">
                  @error('title')
                      <div class="alert alert-danger" role="alert">
                          {{ $message }}
                      </div>
                  @enderror
              </div>
              <div class="mb-3">
                  <label for="formControl2" class="form-label">Breve Descrizione</label>
                  <textarea class="form-control" name="description" id="formControl2" cols="30" rows="10">{{ old('description') }}</textarea>
                  @error('description')
                      <div class="alert alert-danger" role="alert">
                          {{ $message }}
                      </div>
                  @enderror
              </div>
              <button class="btn btn-info" type="submit">Crea</button>

          </form>
      </div>
  </x-app>
