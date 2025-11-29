<div class="container bg-sky-100 w-[100%] h-[100vh]">
    <form wire:submit.prevent="save">
        <label>name</label><br>
        <input type="text" placeholder="your name..." wire:model="name"><br>
        <button class="p-1 bg-green-500 text-white" type="submit">ورود به لابی </button>
        <br>
        @error('name')
        <p>{{$message}}</p>
        @enderror
    </form>
</div>
