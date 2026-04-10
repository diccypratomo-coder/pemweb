<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Login | Graphite Editorial</title>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Manrope:wght@500;700;800&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
              "primary-fixed-dim": "#b6c4ff",
              "surface-tint": "#004ee8",
              "surface-bright": "#fcf9f8",
              "on-surface-variant": "#454652",
              "inverse-primary": "#b6c4ff",
              "error": "#ba1a1a",
              "tertiary-container": "#3a0091",
              "on-tertiary-container": "#a582ff",
              "on-secondary-container": "#006170",
              "primary-fixed": "#dce1ff",
              "on-primary-container": "#7391ff",
              "surface-container-highest": "#e5e2e1",
              "background": "#fcf9f8",
              "surface-container-lowest": "#ffffff",
              "secondary-container": "#54e0fd",
              "surface-dim": "#dcd9d9",
              "on-primary": "#ffffff",
              "on-secondary-fixed": "#001f26",
              "on-primary-fixed": "#001550",
              "on-secondary-fixed-variant": "#004e5b",
              "on-error-container": "#93000a",
              "on-error": "#ffffff",
              "inverse-surface": "#313030",
              "on-background": "#1c1b1b",
              "surface-container-low": "#f6f3f2",
              "surface-variant": "#e5e2e1",
              "on-surface": "#1c1b1b",
              "secondary-fixed": "#a8edff",
              "tertiary": "#22005c",
              "secondary": "#006879",
              "primary-container": "#00267e",
              "primary": "#00154f",
              "outline-variant": "#c6c5d4",
              "tertiary-fixed": "#e9ddff",
              "on-primary-fixed-variant": "#003ab3",
              "surface": "#fcf9f8",
              "surface-container-high": "#ebe7e7",
              "on-tertiary-fixed": "#22005d",
              "inverse-on-surface": "#f3f0ef",
              "error-container": "#ffdad6",
              "secondary-fixed-dim": "#49d7f4",
              "surface-container": "#f0edec",
              "on-secondary": "#ffffff",
              "tertiary-fixed-dim": "#cfbcff",
              "outline": "#767683",
              "on-tertiary-fixed-variant": "#5400cc",
              "on-tertiary": "#ffffff"
            },
            "borderRadius": {
              "DEFAULT": "0.125rem",
              "lg": "0.25rem",
              "xl": "0.5rem",
              "full": "0.75rem"
            },
            "fontFamily": {
              "headline": ["Manrope"],
              "body": ["Inter"],
              "label": ["Inter"]
            }
          }
        }
      };
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .editorial-gradient {
            background: linear-gradient(135deg, #00154f 0%, #00267e 100%);
        }
        .glass-panel {
            background: rgba(252, 249, 248, 0.7);
            backdrop-filter: blur(20px);
        }
    </style>
</head>
<body class="bg-surface font-body text-on-surface overflow-hidden">
  <!-- Main Content Canvas -->
  <main class="min-h-screen flex items-center justify-center relative px-6">
    <!-- Background Architectural Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
      <div class="absolute top-[-10%] right-[-5%] w-[40%] h-[60%] bg-surface-container-low rounded-full opacity-50 blur-3xl"></div>
      <div class="absolute bottom-[-10%] left-[-5%] w-[30%] h-[50%] bg-secondary/5 rounded-full opacity-30 blur-3xl"></div>
    </div>
    <!-- Focused Login Card -->
    <section class="relative z-10 w-full max-w-[1100px] flex shadow-[0px_12px_32px_rgba(28,27,27,0.06)] rounded-xl overflow-hidden bg-surface-container-lowest">
      <!-- Left Side: Editorial Brand Visual -->
      <div class="hidden lg:flex lg:w-1/2 editorial-gradient p-16 flex-col justify-between relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
          <img alt="Architectural workspace" class="w-full h-full object-cover" data-alt="Modern architectural workspace with high ceilings and clean lines in soft neutral tones with natural sunlight streaming through windows" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCgbF6BBlefKnrWJAldTkdl7Rp_JLE7rxZxYzrBvR-XobOLGFaXD7qAa4ETqwbsiU0eUdtdE3TNFTp0lW_NDpshYrPmG9DtAX1P8M4KhO1DNhdIZ5zsdnk9_b5c-vLU6Jn7Ng-LcROrio7MuUXsvua5606wEldiJzfiszDMN5NuTlXm7fWjcqOCJ1Bj907WhR1ef5_9NaKMaiK51Zxxrb0JPvEv841x3V885iCMvsgHAllCv3bLi9MFM-tgNgLO6sUzH-5mxwtZ1V8"/>
        </div>
        <div class="relative z-10">
          <div class="text-white text-2xl font-headline font-extrabold tracking-tighter">
            Graphite Editorial
          </div>
        </div>
        <div class="relative z-10">
          <h1 class="font-headline text-white text-5xl font-bold leading-tight tracking-tight mb-6">
            Systematic<br/>Insight for<br/>Modern Media.
          </h1>
          <p class="text-white/70 font-body text-md max-w-sm leading-relaxed">
            Access your workspace for editorial management, real-time metrics, and architectural data control.
          </p>
        </div>
        <div class="relative z-10 pt-12 border-t border-white/10">
          <span class="text-white/40 text-xs font-label tracking-widest uppercase">Version 4.2.0 — System Core</span>
        </div>
      </div>
      <!-- Right Side: Interaction Layer -->
      <div class="w-full lg:w-1/2 p-12 md:p-20 bg-surface-container-lowest">
        <div class="max-w-md mx-auto">
          <div class="mb-10">
            <h2 class="font-headline text-3xl font-bold text-primary tracking-tight mb-2">Welcome Back</h2>
            <p class="text-on-surface-variant font-body text-sm">Please enter your credentials to access the editorial suite.</p>
          </div>
          <!-- Social Login Options (The Architectural Pattern: Grouped) -->
          <!-- Login Form -->
          <form class="space-y-6">
            <div class="flex p-1 bg-surface-container-high rounded-xl mb-4">
              <button class="flex-1 py-2 text-xs font-label font-bold tracking-widest uppercase rounded-lg bg-surface-container-lowest text-primary shadow-sm transition-all" id="signin-toggle" type="button">
                Sign In
              </button>
              <button class="flex-1 py-2 text-xs font-label font-bold tracking-widest uppercase text-on-surface-variant hover:text-on-surface transition-all" id="signup-toggle" type="button">
                Sign Up
              </button>
            </div>
            <div class="space-y-2">
              <label class="font-label text-[11px] font-bold tracking-widest uppercase text-on-surface/60 px-1">Email Address</label>
              <input class="w-full h-12 px-4 bg-surface-container-high border-none rounded-lg text-on-surface placeholder:text-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all" placeholder="name@graphite.com" type="email"/>
            </div>
            <div class="space-y-2">
              <div class="flex justify-between items-center px-1">
                <label class="font-label text-[11px] font-bold tracking-widest uppercase text-on-surface/60">Password</label>
                <a class="font-label text-[11px] font-semibold tracking-wider text-secondary hover:underline" href="#">Forgot password?</a>
              </div>
              <div class="relative">
                <input class="w-full h-12 px-4 bg-surface-container-high border-none rounded-lg text-on-surface placeholder:text-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all" placeholder="••••••••" type="password"/>
                <button class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant/60 hover:text-on-surface" type="button">
                  <span class="material-symbols-outlined text-sm" data-icon="visibility">visibility</span>
                </button>
              </div>
            </div>
            <div class="space-y-2 hidden" id="confirm-password-field">
              <label class="font-label text-[11px] font-bold tracking-widest uppercase text-on-surface/60 px-1">Confirm Password</label>
              <div class="relative">
                <input class="w-full h-12 px-4 bg-surface-container-high border-none rounded-lg text-on-surface placeholder:text-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all" placeholder="••••••••" type="password"/>
              </div>
            </div>
            <div class="flex items-center gap-3 px-1">
              <input class="w-4 h-4 rounded-sm border-outline-variant/40 text-primary focus:ring-primary/20 bg-surface-container-high" id="remember" type="checkbox"/>
              <label class="font-body text-xs text-on-surface-variant cursor-pointer select-none" for="remember">Keep me signed in for 30 days</label>
            </div>
            <button class="w-full h-14 editorial-gradient text-white font-label text-sm font-bold tracking-widest uppercase rounded-lg shadow-lg hover:shadow-xl hover:scale-[1.01] transition-all active:scale-[0.98]" id="submit-btn" type="submit">
              Sign In
            </button>
          </form>
          <div class="mt-12 text-center">
            <p class="font-body text-sm text-on-surface-variant">
              Don't have an account yet?
              <a class="text-primary font-semibold hover:text-secondary transition-colors ml-1" href="#">Contact Administrator</a>
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- Footer / Legal (Small Scale) -->
    <footer class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-8 whitespace-nowrap opacity-40">
      <a class="font-label text-[10px] tracking-widest uppercase text-on-surface hover:opacity-100 transition-opacity" href="#">Privacy Protocol</a>
      <a class="font-label text-[10px] tracking-widest uppercase text-on-surface hover:opacity-100 transition-opacity" href="#">Editorial Terms</a>
      <a class="font-label text-[10px] tracking-widest uppercase text-on-surface hover:opacity-100 transition-opacity" href="#">System Status</a>
    </footer>
  </main>
  <!-- Semantic Shell Suppression Logic: No Nav Shell for Focused Transactional Flow -->
  <script>
    const signInBtn = document.getElementById('signin-toggle');
    const signUpBtn = document.getElementById('signup-toggle');
    const confirmPassField = document.getElementById('confirm-password-field');
    const submitBtn = document.getElementById('submit-btn');
    const rememberMe = document.querySelector('.flex.items-center.gap-3.px-1');

    function toggleMode(isSignUp) {
      if (isSignUp) {
        signUpBtn.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
        signUpBtn.classList.remove('text-on-surface-variant');
        signInBtn.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
        signInBtn.classList.add('text-on-surface-variant');

        confirmPassField.classList.remove('hidden');
        rememberMe.classList.add('hidden');
        submitBtn.textContent = 'Sign Up';
      } else {
        signInBtn.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
        signInBtn.classList.remove('text-on-surface-variant');
        signUpBtn.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
        signUpBtn.classList.add('text-on-surface-variant');

        confirmPassField.classList.add('hidden');
        rememberMe.classList.remove('hidden');
        submitBtn.textContent = 'Sign In';
      }
    }

    signInBtn.addEventListener('click', () => toggleMode(false));
    signUpBtn.addEventListener('click', () => toggleMode(true));
  </script>
</body></html>