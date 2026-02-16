  <x-app>
      <div class="container mt-5">
          <h1>Modifica Task</h1>
          <form action="{{ route('todo.update', ['todo' => $todo]) }}" method="POST">
              @csrf
              @method('PUT')
              <div class="mb-3">
                  <label for="formControl1" class="form-label">Titolo Attività</label>
                  <input type="title" value="{{ $todo->title }}" class="form-control" id="formControl1"
                      placeholder="Inserisci un titolo" name="title">
                  @error('title')
                      <div class="alert alert-danger" role="alert">
                          {{ $message }}
                      </div>
                  @enderror
              </div>
              <div class="mb-3">
                  <label for="formControl2" class="form-label">Breve Descrizione</label>
                  <textarea class="form-control" name="description" id="formControl2" cols="30" rows="10">{{ $todo->description }}</textarea>
                  @error('description')
                      <div class="alert alert-danger" role="alert">
                          {{ $message }}
                      </div>
                  @enderror
              </div>
              <div class="mb-3">
                  <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" @if ($todo->is_complete) checked @endif
                          name="is_complete" id="inlineRadio1" value="1">
                      <label class="form-check-label" for="inlineRadio1">Completato</label>
                  </div>
                  <div class="form-check form-check-inline">
                      <input class="form-check-input" @if (!$todo->is_complete) checked @endif type="radio"
                          name="is_complete" id="inlineRadio2" value="0">
                      <label class="form-check-label" for="inlineRadio2">Da completare</label>
                  </div>

              </div>
              <button class="btn btn-info" type="submit">Aggiorna</button>

          </form>
      </div>
  </x-app>
