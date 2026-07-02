<footer class="bg-red-900 text-white mt-auto">
    <div class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-red-100">
        <div>
            <h3 class="font-display font-semibold text-white mb-2">Universidad Autónoma Tomás Frías</h3>
            <p>Plataforma para que los estudiantes creen y organicen sus horarios de clases de forma sencilla.</p>
        </div>
        <div>
            <h3 class="font-display font-semibold text-white mb-2">Enlaces</h3>
            <ul class="space-y-1">
                <li><a href="{{ url('/') }}" class="hover:text-white transition">Escritorio</a></li>
                <li><a href="{{ url('/horarios') }}" class="hover:text-white transition">Mis Horarios</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-display font-semibold text-white mb-2">Contacto</h3>
            <p>soporte@uatf.edu.bo</p>
        </div>
    </div>
    <div class="text-center text-xs text-red-300 py-3 border-t border-red-700">
        &copy; {{ date('Y') }} Universidad Autónoma Tomás Frías. Todos los derechos reservados.
    </div>
</footer>