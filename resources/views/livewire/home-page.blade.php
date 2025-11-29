<div dir="rtl" class="">




    <div>
        <div class="flex space-around   bg-sky-300  ">


            <div class="sidebar w-[20%]  bg-gray-300 rounded-md h-[100vh]">
                <h1 class="text-[20px] text-center">{{auth()->user()->name}}</h1>
                <hr>
                <hr>
                <hr>
                <hr>
                <br>
                <p class="text-center text-[24px]">کاربران آنلاین</p><br><br>
                <ul id="online-user">

                </ul>

            </div>

            <div class="content w-[80%]  bg-gray-200 rounded-md h-[100vh]">

                <div class="flex justify-items-center justify-center w-[100%] bg-rose-100 h-[30vh]">
                    <ul wire:ignore class="select-none">
                        <li class="select-none"><p class="cursor-pointer" wire:click="broadcast('plus')">plus</p>
                            <br> <span id="count-plus">0</span>
                        </li>
                        <li class="select-none"><p class="cursor-pointer" wire:click="broadcast('menha')">menha</p>
                            <br> <span id="count-menha">0</span>

                        </li>
                        <li class="select-none"><p class="cursor-pointer select-none" wire:click="broadcast('zarb')">
                                zarb</p>
                            <br> <span id="count-zarb">0</span>
                        </li>
                    </ul>
                </div>
                <br>
                <hr>
                <div class="chats w-[100%] h-auto ">
                    <p id="chat-list"></p>
                </div>


                <div class="typing h-[8em] w-[100%] fixed bottom-[0]">
                    <input type="text"
                           class="   rounded-md border-2 border-gray-500 w-[75%]  mr-[3%] h-[5em] bg-gray-100"><br>
                    <button class=" w-[1010px] mr-[3%] bg-green-300 p-2 rounded-md top-[1%]" type="submit">ارسال پیام
                    </button>

                </div>
            </div>
        </div>
    </div>


</div>
@script
<script>

    const chatList = document.getElementById('chat-list');
    const onlineUser = document.getElementById('online-user');


    Echo.join('lobby')
        .here(users => {
            handlerHereUser()
        })
        .joining(welcomJoining)
        .leaving(leave)

    function handlerHereUser(users)
    {
users.forEach(user => addUserToOnlineList(user))
    }

function addUserToOnlineList(){

        const userElement = document.getElementById(`online-user-wrapper-${user.uuid}`)

}




    function welcomJoining(user) {
// console.log(user)
        chatList.innerHTML += renderMessage(user.name, 'وارذ شد')
        onlineUser.innerHTML += onlineusers1(user.name)
        addUserToOnlineList(user)
    }

    function leave(user) {
// console.log(user)
        chatList.innerHTML += renderMessage1(user.name, 'خرج شد')

    }

    function renderMessage(name, email) {
        return `<h1 class="bg-green-300 p-2 text-[20px]"> به گروه خوش امدید ${name}  </h1>
<p>${email}</p>
`
    }

    function renderMessage1(name, email) {
        return `<h1 class="bg-قثی-300 p-2 text-[20px]"> از گروه رفت ${name}  </h1>
<p>${email}</p>
`
    }

    function onlineusers1(name, email,uuid) {
        return `<li id="online-user-wrapper-${uuid}">
        <div>
            <p>${name}</p>
        </div>
        <br>
        <div>
            <p id="online-user-status-${uuid}"></p>
        </div>
    </li>

`
    }



</script>
@endscript
