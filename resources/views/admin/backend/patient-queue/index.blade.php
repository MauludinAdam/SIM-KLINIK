@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><h5 class="fs-5">{{ $subtitle }}</h5></div>
        </div>
        <div class="card-body">
            <table id="myTable" class="table" style="width: 100%">
                <thead>
                    <tr>
                        <th>No</td>
                        <th>Queue Number</td>
                        <th>Registration Time</th>
                        <th>Name</th>
                        <th>Services</th>
                        <th>Birth Date</th>
                        <th>Complaint</th>
                        <th>Status</th>
                        <th>Doctor</th>
                        <th>National ID (NIK)</th>
                        <th>Actions</td>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($queue as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->queue_number }}</td>
                            <td>{{ $row->created_at }}</td>
                            <td>{{ $row->patient->name }}</td>
                            <td>{{ $row->service }}</td>
                            <td>{{ $row->patient->birth_date }}</td>
                            <td>{{ $row->complaint }}</td>
                            <td>
                                @if ($row->status == 'Waiting')
                                    <span class="badge bg-warning">Waiting</span>
                                @elseif($row->status == 'In Progress')
                                    <span class="badge bg-primary">In Progress</span>
                                    @elseif ($row->status == 'Completed')
                                    <span class="badge bg-success">Completed</span>
                                    @else
                                    <span class="badge bg-secondary">{{ ucfirst($row->status) }}</span>
                                @endif
                            </td>
                            <td>{{ $row->doctor->name }}</td>
                            <td>{{ $row->patient->national_id }}</td>
                            <td class="d-flex gap-1">
                                <a href="{{ route('patient-queue.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('patient-queue.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Are you sure want to delete this data ?')">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                                 
                                 <button onclick="callQueue('Nomor antrean {{ $row->queue_number }}, atas nama {{ $row->patient->name }}, silahkan menuju ke {{ $row->doctor->name }}, terima kasih...')" id="infoAntrian" class="btn btn-primary btn-sm">Call</button>

                                <script>
                                function callQueue(fullText) {
                                let audio = new Audio("https://www.myinstants.com/media/sounds/ding-sound-effect_2.mp3"); // Suara ding dong
                                audio.play(); // Mainkan suara

                                audio.onended = function() {
                                    setTimeout(() => { // Tambah delay biar voice-nya ke-load dulu
                                        let msg = new SpeechSynthesisUtterance(fullText);

                                        let voices = speechSynthesis.getVoices();
                                        let indonesianVoice = voices.find(voice => voice.lang === "id-ID") || voices.find(voice => voice.name.includes("Google")) || voices[0];

                                        msg.voice = indonesianVoice;
                                        msg.rate = 0.8;
                                        msg.pitch = 1.1;
                                        msg.volume = 1;
                                        msg.lang = 'id-ID'; // Bahasa Indonesia

                                        window.speechSynthesis.speak(msg);
                                    }, 500); // Delay 500ms buat nunggu voice ke-load
                                };

                                // Fix bug: Tunggu sampai voice list ter-load sebelum ngomong
                                if (speechSynthesis.getVoices().length === 0) {
                                    speechSynthesis.onvoiceschanged = function() {
                                        audio.onended();
                                    };
                                }
                            }
                        </script>
                                
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
