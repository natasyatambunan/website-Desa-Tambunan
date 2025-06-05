<x-layout>
  <section id="register" class="py-5" style="min-height: 100vh; background-color: #f8f9fa;">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;" data-aos="fade-up" data-aos-delay="100">
      <div class="card shadow-lg p-4" style="width: 100%; max-width: 500px;">
        <h3 class="text-center mb-4">Register a New Account</h3>

        <form action="{{ route('register') }}" method="POST">
          @csrf

          <!-- Username -->
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input 
              type="text" 
              name="username" 
              id="username"
              class="form-control @error('username') is-invalid @enderror" 
              value="{{ old('username') }}" 
              placeholder="Enter your name" 
              required
            >
            @error('username')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input 
              type="email" 
              name="email" 
              id="email"
              class="form-control @error('email') is-invalid @enderror" 
              value="{{ old('email') }}" 
              placeholder="Enter your email" 
              required
            >
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input 
              type="password" 
              name="password" 
              id="password"
              class="form-control @error('password') is-invalid @enderror" 
              placeholder="Create a password" 
              required
            >
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Confirm Password -->
          <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input 
              type="password" 
              name="password_confirmation" 
              id="password_confirmation"
              class="form-control @error('password_confirmation') is-invalid @enderror" 
              placeholder="Confirm your password" 
              required
            >
            @error('password_confirmation')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Submit -->
          <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
      </div>
    </div>
  </section>
</x-layout>
