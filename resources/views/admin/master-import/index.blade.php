<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Importador Maestro</h1>
                <p class="mt-2 text-sm text-slate-500">Carga productos completos por SKU con validacion previa, creacion opcional de catalogos y calculo automatico de precios.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.master-import.template') }}" class="btn-secondary">Descargar plantilla</a>
                <a href="{{ route('admin.master-import.template.example') }}" class="btn-primary">Descargar plantilla con ejemplo</a>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell grid gap-6 xl:grid-cols-[1.4fr_0.9fr]">
        <div class="card-panel space-y-6 p-6">
            @include('admin.partials.form-errors')

            <div>
                <h2 class="text-xl font-black text-slate-950">Subir archivo maestro</h2>
                <p class="mt-2 text-sm leading-7 text-slate-500">Soporta CSV y XLSX. La vista previa valida SKU, categorias, marcas, tags, atributos, variantes, multimedia, proveedor, stock, SEO y precio calculado antes de aplicar cambios.</p>
            </div>

            <form action="{{ route('admin.master-import.preview') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="file" name="file" accept=".csv,.txt,.xlsx" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">

                <div class="grid gap-3 md:grid-cols-3">
                    <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700">
                        <input type="checkbox" name="create_missing_categories" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600">
                        Crear categorias faltantes
                    </label>
                    <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700">
                        <input type="checkbox" name="create_missing_brands" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600">
                        Crear marcas faltantes
                    </label>
                    <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700">
                        <input type="checkbox" name="create_missing_tags" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600">
                        Crear tags faltantes
                    </label>
                </div>

                <button type="submit" class="btn-primary">Generar vista previa</button>
            </form>

            <div class="rounded-3xl border border-stone-200 bg-white p-5">
                <div>
                    <h3 class="text-lg font-black text-slate-950">Pegar desde ChatGPT</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">Puedes pegar una o varias lineas generadas por ChatGPT. Cada producto debe venir en una sola linea. Las columnas deben estar separadas por <strong>|</strong> y respetar el orden oficial de la plantilla.</p>
                    <p class="mt-2 text-sm leading-7 text-slate-600">Si un campo tambien necesita usar <strong>|</strong> internamente, envialo entre comillas dobles. Ejemplo: <code>"Nuevos ingresos|Gaming"</code>. Si prefieres, tambien puedes usar comas dentro de campos como tags o imagenes.</p>
                    <p class="mt-3 rounded-2xl bg-stone-50 p-3 font-mono text-xs text-slate-700 break-all">SKU001|Laptop Lenovo LOQ 15IRX9|lenovo-loq-15irx9|Laptops|Gaming|Lenovo|...</p>
                </div>

                <form action="{{ route('admin.master-import.preview') }}" method="POST" class="mt-5 space-y-5">
                    @csrf
                    <textarea name="pasted_text" rows="10" class="w-full rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700" placeholder="Pega aqui una o varias lineas separadas por |"></textarea>

                    <div class="grid gap-3 md:grid-cols-3">
                        <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700">
                            <input type="checkbox" name="create_missing_categories" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600">
                            Crear categorias faltantes
                        </label>
                        <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700">
                            <input type="checkbox" name="create_missing_brands" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600">
                            Crear marcas faltantes
                        </label>
                        <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700">
                            <input type="checkbox" name="create_missing_tags" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600">
                            Crear tags faltantes
                        </label>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit" class="btn-primary">Previsualizar</button>
                        <button type="reset" class="btn-secondary">Limpiar</button>
                    </div>
                </form>
            </div>

            <div class="space-y-4 rounded-3xl border border-stone-200 bg-stone-50 p-5">
                <div>
                    <h3 class="text-base font-black text-slate-950">Guia rapida de la plantilla</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">Usa siempre la plantilla oficial. Las columnas historicas se mantienen igual y las nuevas columnas se agregan solo al final para conservar compatibilidad total.</p>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl border border-stone-200 bg-white p-4">
                        <p class="text-sm font-semibold text-slate-900">Campos obligatorios por fila</p>
                        <ul class="mt-3 space-y-2 text-sm text-slate-600">
                            <li><strong>sku</strong>: siempre obligatorio.</li>
                            <li><strong>nombre</strong> y <strong>categoria</strong>: obligatorios si el SKU no existe y el producto se va a crear.</li>
                            <li><strong>costo_proveedor</strong>: obligatorio si no usas precio manual.</li>
                            <li><strong>precio_manual</strong>: obligatorio si <strong>usar_precio_manual</strong> = 1.</li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-stone-200 bg-white p-4">
                        <p class="text-sm font-semibold text-slate-900">Campos opcionales</p>
                        <ul class="mt-3 space-y-2 text-sm text-slate-600">
                            <li>Subcategoria, marca, descripciones, stock minimo y datos del proveedor.</li>
                            <li>SEO basico y avanzado: meta, canonical, Open Graph, Twitter y keywords.</li>
                            <li>Multimedia, datos fisicos, garantia, identificadores, logistica y marketing.</li>
                            <li>Visibilidad comercial y control IA.</li>
                        </ul>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl border border-stone-200 bg-white p-4 text-sm text-slate-600">
                        <p class="font-semibold text-slate-900">Como llenar tags</p>
                        <p class="mt-2 leading-7">Separa etiquetas con <strong>|</strong> o coma.</p>
                        <div class="mt-3 rounded-2xl bg-stone-50 p-3 font-mono text-xs text-slate-700">Nuevos ingresos|Gaming|Para oficina</div>
                    </div>

                    <div class="rounded-2xl border border-stone-200 bg-white p-4 text-sm text-slate-600">
                        <p class="font-semibold text-slate-900">Actualizacion por SKU</p>
                        <p class="mt-2 leading-7">Si el <strong>sku</strong> ya existe, el importador actualiza ese producto. Si no existe, lo crea. No dupliques SKUs.</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-stone-200 bg-white p-4 text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">Como llenar atributos_json</p>
                    <p class="mt-2 leading-7">Usa un objeto JSON donde la clave sea el nombre del atributo y el valor sea su contenido tecnico.</p>
                    <div class="mt-3 rounded-2xl bg-stone-50 p-3 font-mono text-xs text-slate-700 break-all">{&quot;Procesador&quot;:&quot;Intel Core i5&quot;,&quot;Memoria RAM&quot;:&quot;16 GB&quot;,&quot;Almacenamiento&quot;:&quot;512 GB SSD&quot;}</div>
                </div>

                <div class="rounded-2xl border border-stone-200 bg-white p-4 text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">Como llenar variantes_json</p>
                    <p class="mt-2 leading-7">Usa un arreglo JSON. Cada variante necesita al menos <strong>sku</strong>, <strong>stock</strong>, <strong>options</strong> y costo o precio segun si el calculo es automatico o manual.</p>
                    <div class="mt-3 rounded-2xl bg-stone-50 p-3 font-mono text-xs text-slate-700 break-all">[{&quot;sku&quot;:&quot;LAP-DEMO-001-16-512&quot;,&quot;cost_price&quot;:1200,&quot;stock&quot;:5,&quot;manual_price_override&quot;:false,&quot;options&quot;:{&quot;RAM&quot;:&quot;16 GB&quot;,&quot;Capacidad&quot;:&quot;512 GB SSD&quot;}}]</div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl border border-stone-200 bg-white p-4 text-sm text-slate-600">
                        <p class="font-semibold text-slate-900">Multimedia opcional</p>
                        <ul class="mt-2 space-y-2 leading-7">
                            <li><strong>imagen_principal</strong>: <code>SKU_main.webp</code></li>
                            <li><strong>imagenes</strong>: <code>SKU_01.webp|SKU_02.webp|SKU_03.webp</code></li>
                            <li><strong>video_youtube</strong>: URL publica de YouTube</li>
                            <li><strong>manual_pdf</strong>: <code>SKU_manual.pdf</code></li>
                            <li><strong>ficha_tecnica_pdf</strong>: <code>SKU_ficha.pdf</code></li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-stone-200 bg-white p-4 text-sm text-slate-600">
                        <p class="font-semibold text-slate-900">Compatibilidad hacia atras</p>
                        <p class="mt-2 leading-7">Los archivos antiguos siguen funcionando porque el importador solo exige las columnas historicas. Todas las nuevas columnas son opcionales y, si vienen vacias, se ignoran sin generar error.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card-panel p-6">
                <h2 class="text-xl font-black text-slate-950">Plantilla oficial</h2>
                <p class="mt-2 text-sm text-slate-500">Descarga la version vacia para cargas limpias o la version con ejemplo para copiar la estructura completa en Excel, LibreOffice o Google Sheets.</p>
                <div class="mt-5 rounded-2xl bg-stone-50 p-4 text-xs leading-6 text-slate-600">
                    <p class="font-semibold text-slate-800">Columnas obligatorias del archivo</p>
                    <p class="mt-2">{{ implode(' · ', app(\App\Services\MasterProductImportService::class)->requiredTemplateHeaders()) }}</p>
                    <p class="mt-4 font-semibold text-slate-800">Total de columnas de la plantilla completa: {{ count(app(\App\Services\MasterProductImportService::class)->templateHeaders()) }}</p>
                </div>
            </div>

            <div class="card-panel p-6">
                <h2 class="text-xl font-black text-slate-950">Nuevos bloques agregados</h2>
                <div class="mt-5 space-y-3 text-sm text-slate-600">
                    <p>Modelo del producto</p>
                    <p>Multimedia y SEO de imagenes</p>
                    <p>SEO avanzado</p>
                    <p>Datos fisicos y garantia</p>
                    <p>Identificadores y logistica</p>
                    <p>Marketing, visibilidad y control IA</p>
                </div>
            </div>

            <div class="card-panel p-6">
                <h2 class="text-xl font-black text-slate-950">Ultimos resultados</h2>
                <div class="mt-5 space-y-3">
                    @forelse ($options['recentRuns'] as $run)
                        <div class="rounded-2xl border border-stone-200 px-4 py-3 text-sm">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-semibold text-slate-900">{{ $run->file_name }}</p>
                                <span class="inline-flex rounded-full px-2 py-1 text-[11px] font-semibold {{ $run->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $run->status === 'completed' ? 'Completado' : 'Fallido' }}
                                </span>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">{{ $run->created_count }} creados · {{ $run->updated_count }} actualizados · {{ $run->error_count }} errores</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Aun no se registran importaciones maestras.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
