<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realtime Voting App</title>

    @vite(['resources/js/app.js'])

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f7fb;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .container{
            width:100%;
            max-width:900px;
        }

        .title{
            text-align:center;
            margin-bottom:40px;
        }

        .title h1{
            font-size:40px;
            color:#1e293b;
            margin-bottom:10px;
        }

        .title p{
            color:#64748b;
        }

        .card-wrapper{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .candidate{
            font-size:28px;
            font-weight:bold;
            color:#0f172a;
            margin-bottom:20px;
        }

        .vote-count{
            font-size:18px;
            color:#475569;
            margin-bottom:20px;
        }

        .vote-number{
            font-size:35px;
            font-weight:bold;
            color:#2563eb;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:12px;
            background:#2563eb;
            color:white;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#1d4ed8;
        }

        .realtime-badge{
            margin-top:40px;
            text-align:center;
            color:#16a34a;
            font-weight:bold;
        }

    </style>

</head>
<body>

<div class="container">

    <div class="title">
        <h1>Voting Presma</h1>
        <p>Silahkan Voting Sesuai Pilihan Anda🤓</p>
    </div>

    <div class="card-wrapper">

        @foreach($votes as $vote)

            <div class="card">

                <div class="candidate">
                    {{ $vote->candidate }}
                </div>

                <div class="vote-count">
                    Total Vote
                    <div
                        class="vote-number"
                        id="vote-{{ $vote->id }}"
                    >
                        {{ $vote->total }}
                    </div>
                </div>

                <button onclick="vote({{ $vote->id }})">
                    Vote Sekarang
                </button>

            </div>

        @endforeach

    </div>

    <div class="realtime-badge">
        ● Realtime Connected
    </div>

</div>

<script>

function vote(id)
{
    fetch('/vote/' + id, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    });
}

document.addEventListener("DOMContentLoaded", () => {

    window.Echo.channel('votes')
    .listen('.vote.updated', (e) => {

        e.votes.forEach(vote => {

            document.getElementById(
                'vote-' + vote.id
            ).innerText = vote.total;

        });

    });

});

</script>

</body>
</html>

