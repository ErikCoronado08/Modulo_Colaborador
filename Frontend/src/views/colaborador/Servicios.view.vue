<template>
  <div class="p-4 sm:p-8 max-w-[1400px] mx-auto bg-[#F8F9FA] font-sans text-slate-800 antialiased min-h-screen">
    
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10 pb-6 border-b border-slate-200/60">
      <div>
        <div class="flex items-center gap-2.5">
          <span class="p-2 rounded-xl bg-orange-100 text-[#C85F10]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </span>
          <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Gestión de Colaboradores</h2>
        </div>
        <p class="text-sm font-medium text-slate-500 mt-2 max-w-2xl">
          Administre perfiles, documentación, tarifas mercantiles y métricas operativas de prestadores en tiempo real.
        </p>
      </div>
      
      <div class="relative w-full md:w-80" v-if="currentView === 'list'">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </span>
        <input 
          v-model="textoBusqueda" 
          type="text" 
          placeholder="Buscar por colaborador u oficio..." 
          class="w-full bg-white text-sm font-medium rounded-xl pl-11 pr-4 py-3 border border-slate-200 focus:outline-none focus:border-[#C85F10] focus:ring-4 focus:ring-orange-500/10 text-slate-700 shadow-sm transition-all" 
        />
      </div>
    </header>

    <div v-if="currentView === 'list'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
      <div class="bg-white p-5 rounded-2xl border border-slate-200/60 shadow-sm flex items-center justify-between">
        <div>
          <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Colaboradores</span>
          <h3 class="text-2xl font-black text-slate-800 mt-1">{{ services.length }}</h3>
        </div>
        <span class="p-3 rounded-xl bg-slate-50 text-slate-500 font-bold text-sm">Activos</span>
      </div>
      <div class="bg-white p-5 rounded-2xl border border-slate-200/60 shadow-sm flex items-center justify-between">
        <div>
          <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Verificados</span>
          <h3 class="text-2xl font-black text-emerald-600 mt-1">
            {{ totalVerificados }}
          </h3>
        </div>
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
      </div>
      <div class="bg-white p-5 rounded-2xl border border-slate-200/60 shadow-sm flex items-center justify-between">
        <div>
          <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Incidentes / Quejas</span>
          <h3 class="text-2xl font-black text-rose-600 mt-1">
            {{ totalQuejas }}
          </h3>
        </div>
        <span class="p-2 rounded-lg bg-rose-50 text-rose-500">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </span>
      </div>
      <div class="bg-white p-5 rounded-2xl border border-slate-200/60 shadow-sm flex items-center justify-between">
        <button @click="openForm()" class="w-full h-full bg-[#C85F10] text-white rounded-xl font-bold text-sm tracking-wide flex items-center justify-center gap-2 shadow-lg shadow-orange-600/10 hover:bg-[#92421E] active:scale-[0.98] transition-all py-4">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
          </svg>
          Nuevo Colaborador
        </button>
      </div>
    </div>

    <div v-if="currentView === 'list'" class="space-y-6">
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
              <tr class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200/60">
                <th class="py-4 px-6">Colaborador</th>
                <th class="py-4 px-6">Especialidad</th>
                <th class="py-4 px-6">Estado Cuenta</th>
                <th class="py-4 px-6">Expediente</th>
                <th class="py-4 px-6 text-center">Reportes</th>
                <th class="py-4 px-6">Alta</th>
                <th class="py-4 px-6 text-right">Acciones</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm font-medium">
              <tr v-if="serviciosFiltrados.length === 0">
                <td colspan="7" class="py-14 text-center text-slate-400 font-medium bg-slate-50/20">
                  <div class="max-w-sm mx-auto flex flex-col items-center justify-center gap-3">
                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m6 4.125l2.25 2.25m0 0l2.25 2.25m-2.25-2.25l-2.25 2.25m2.25-2.25l2.25-2.25M3.75 7.5A2.25 2.25 0 016 5.25h12a2.25 2.25 0 012.25 2.25m-16.5 0h16.5" />
                    </svg>
                    <span>Sin registros que coincidan con la consulta actual.</span>
                  </div>
                </td>
              </tr>
              
              <tr v-for="item in serviciosFiltrados" :key="item.id" class="hover:bg-slate-50/60 transition-all group">
                <td class="py-4 px-6">
                  <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center overflow-hidden border-2 border-white ring-4 ring-slate-100 shadow-sm">
                      <img :src="'https://ui-avatars.com/api/?name=' + item.nombre + '&background=FFF2E3&color=C85F10&bold=true'" alt="Avatar" class="w-full h-full object-cover" />
                    </div>
                    <div>
                      <div class="font-bold text-slate-900 group-hover:text-[#C85F10] transition-colors">{{ item.nombre }}</div>
                      <div class="text-[12px] text-slate-400 font-normal mt-0.5">{{ item.correo }}</div>
                    </div>
                  </div>
                </td>

                <td class="py-4 px-6">
                  <div class="text-slate-800 font-bold text-sm">{{ item.oficio }}</div>
                  <div class="text-[11px] text-slate-400 font-medium mt-0.5 bg-slate-100 inline-block px-1.5 py-0.5 rounded">{{ item.subcategoria }}</div>
                </td>

                <td class="py-4 px-6">
                  <span v-if="item.estado === 'ACTIVO'" class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-[11px] font-bold px-3 py-1 rounded-full border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>ACTIVO
                  </span>
                  <span v-else-if="item.estado === 'PENDIENTE'" class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 text-[11px] font-bold px-3 py-1 rounded-full border border-amber-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>PENDIENTE
                  </span>
                  <span v-else-if="item.estado === 'SUSPENDIDO'" class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-700 text-[11px] font-bold px-3 py-1 rounded-full border border-rose-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>SUSPENDIDO
                  </span>
                  <span v-else-if="item.estado === 'VERIFICADO'" class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full border border-blue-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>VERIFICADO
                  </span>
                </td>

                <td class="py-4 px-6 text-[13px]">
                  <span v-if="item.documentacion === 'Completa'" class="text-emerald-600 flex items-center gap-1.5 font-bold">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg> Completa
                  </span>
                  <span v-else-if="item.documentacion === 'En revisión'" class="text-amber-600 flex items-center gap-1.5 font-bold">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg> En revisión
                  </span>
                  <span v-else-if="item.documentacion === 'Bloqueada'" class="text-rose-600 flex items-center gap-1.5 font-bold">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg> Bloqueada
                  </span>
                  <span v-else-if="item.documentacion === 'Auditada'" class="text-blue-600 flex items-center gap-1.5 font-bold">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M2.166 4.9L10 1.154l7.834 3.74A1 1 0 0118.5 5.775v4.305a13.058 13.058 0 01-3.598 8.878 1 1 0 01-1.34.073L10 16.667l-3.562 2.365a1 1 0 01-1.34-.073A13.058 13.058 0 015.5 10.08V5.775a1 1 0 01.666-.925zM10 5a1 1 0 00-1 1v3a1 1 0 102 0V6a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg> Auditada
                  </span>
                </td>

                <td class="py-4 px-6 text-center font-bold">
                  <span v-if="item.quejas > 0" class="bg-rose-50 text-rose-600 px-2.5 py-1 rounded-lg text-xs font-black border border-rose-100">
                    {{ item.quejas }} Malas
                  </span>
                  <span v-else class="text-slate-400 text-xs font-normal">—</span>
                </td>

                <td class="py-4 px-6 text-slate-500 font-medium text-[13px]">
                  {{ item.registro }}
                </td>

                <td class="py-4 px-6 text-right font-bold space-x-1">
                  <button type="button" @click="openForm(item)" class="text-slate-600 hover:text-[#C85F10] hover:bg-orange-50 p-2 rounded-xl transition duration-150 inline-flex items-center justify-center" title="Editar">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                  </button>
                  <button type="button" @click="eliminarService(item.id)" class="text-slate-400 hover:text-rose-600 hover:bg-rose-50 p-2 rounded-xl transition duration-150 inline-flex items-center justify-center" title="Eliminar">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 003 3h10M9 3h6m-12 4h16" />
                    </svg>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex items-center justify-between text-[13px] text-slate-500 font-semibold">
          <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-slate-400"></span>
            <span>Mapeando un total de {{ serviciosFiltrados.length }} entidades operativas</span>
          </div>
        </div>
      </div>
    </div>

    <div v-else-if="currentView === 'form'" class="max-w-3xl mx-auto mt-4">
      <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-10 shadow-xl shadow-slate-100/40 relative overflow-hidden">
        
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-slate-100">
          <div class="h-full bg-[#C85F10] transition-all duration-300" :style="estiloProgreso"></div>
        </div>

        <div class="pb-6 border-b border-slate-100 mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <h3 class="text-xl font-black text-slate-900 tracking-tight">
              {{ form.id ? 'Modificar Registro Laboral' : 'Inscripción de Colaborador' }}
            </h3>
            <p class="text-xs font-semibold text-slate-400 mt-1 uppercase tracking-wider">Flujo guiado de asignación de mercado</p>
          </div>
          
          <div class="flex items-center gap-2">
            <span v-for="step in 4" :key="step" class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black transition-all"
              :class="currentStep === step ? 'bg-[#C85F10] text-white shadow-md shadow-orange-500/20 ring-4 ring-orange-500/10' : currentStep > step ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-400'">
              {{ step }}
            </span>
          </div>
        </div>

        <form @submit.prevent="nextStep" class="space-y-8 min-h-[340px]">
          
          <div v-if="currentStep === 1" class="space-y-6 animate-fade-in">
            <h4 class="text-xs font-black text-[#C85F10] uppercase tracking-widest flex items-center gap-2">
              <span class="w-1.5 h-3 bg-[#C85F10] rounded-full"></span>Fase 1: Clasificación de Talento
            </h4>
            <div class="grid grid-cols-1 gap-5">
              <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Nombre completo</label>
                <input v-model="form.nombre" type="text" placeholder="Ej. Juan Pérez" class="w-full bg-white border border-slate-200 text-sm font-semibold rounded-xl p-3.5 text-slate-800 focus:outline-none focus:border-[#C85F10] focus:ring-4 focus:ring-orange-500/10 transition-all" required />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Correo de contacto</label>
                <input v-model="form.correo" type="email" placeholder="juan.p@jobhub.com" class="w-full bg-white border border-slate-200 text-sm font-semibold rounded-xl p-3.5 text-slate-800 focus:outline-none focus:border-[#C85F10] focus:ring-4 focus:ring-orange-500/10 transition-all" required />
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Oficio Primario</label>
                  <div class="relative">
                    <select v-model="form.oficio" class="w-full bg-white border border-slate-200 text-sm font-bold rounded-xl p-3.5 pr-10 text-slate-800 focus:outline-none focus:border-[#C85F10] focus:ring-4 focus:ring-orange-500/10 transition-all appearance-none">
                      <option v-for="o in oficiosDisponibles" :key="o" :value="o">{{ o }}</option>
                    </select>
                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                      </svg>
                    </span>
                  </div>
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Especialidad / Subcategoría</label>
                  <input v-model="form.subcategoria" type="text" placeholder="Ej. Alta tensión / Fugas ocultas" class="w-full bg-white border border-slate-200 text-sm font-semibold rounded-xl p-3.5 text-slate-800 focus:outline-none focus:border-[#C85F10] focus:ring-4 focus:ring-orange-500/10 transition-all" required />
                </div>
              </div>
            </div>
          </div>

          <div v-if="currentStep === 2" class="space-y-6 animate-fade-in">
            <h4 class="text-xs font-black text-[#C85F10] uppercase tracking-widest flex items-center gap-2">
              <span class="w-1.5 h-3 bg-[#C85F10] rounded-full"></span>Fase 2: Estructura de Costos
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
              <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Modelo de Cobro</label>
                <div class="relative">
                  <select v-model="form.tipoTarifa" class="w-full bg-white border border-slate-200 text-sm font-bold rounded-xl p-3.5 pr-10 text-slate-800 focus:outline-none focus:border-[#C85F10] focus:ring-4 focus:ring-orange-500/10 transition-all appearance-none">
                    <option value="Por hora">Por tarifa horaria</option>
                    <option value="Por servicio base">Por iguala / Servicio Base</option>
                    <option value="Por proyecto">Por ajuste cerrado / Obra completa</option>
                  </select>
                  <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                  </span>
                </div>
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Precio por Unidad (MXN)</label>
                <div class="relative">
                  <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 font-bold text-sm">$</span>
                  <input v-model="form.precioUnidad" type="number" placeholder="0.00" class="w-full bg-white border border-slate-200 text-sm font-bold rounded-xl pl-8 pr-4 p-3.5 text-slate-800 focus:outline-none focus:border-[#C85F10] focus:ring-4 focus:ring-orange-500/10 transition-all" required />
                </div>
              </div>
            </div>
          </div>

          <div v-if="currentStep === 3" class="space-y-6 animate-fade-in">
            <h4 class="text-xs font-black text-[#C85F10] uppercase tracking-widest flex items-center gap-2">
              <span class="w-1.5 h-3 bg-[#C85F10] rounded-full"></span>Fase 3: Portafolio y Skills
            </h4>
            <div class="space-y-5">
              <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Años / Tipo de Experiencia</label>
                <input v-model="form.experiencia" type="text" placeholder="Ej. 5 años en mantenimiento industrial" class="w-full bg-white border border-slate-200 text-sm font-semibold rounded-xl p-3.5 text-slate-800 focus:outline-none focus:border-[#C85F10] focus:ring-4 focus:ring-orange-500/10 transition-all" required />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Resumen Operativo del Servicio</label>
                <textarea v-model="form.descripcion" rows="4" placeholder="Describa a detalle el alcance de los trabajos..." class="w-full bg-white border border-slate-200 text-sm font-semibold rounded-xl p-3.5 text-slate-800 focus:outline-none focus:border-[#C85F10] focus:ring-4 focus:ring-orange-500/10 transition-all resize-none" required></textarea>
              </div>
            </div>
          </div>

          <div v-if="currentStep === 4" class="space-y-6 animate-fade-in">
            <h4 class="text-xs font-black text-[#C85F10] uppercase tracking-widest flex items-center gap-2">
              <span class="w-1.5 h-3 bg-[#C85F10] rounded-full"></span>Fase 4: Logística y Herramental
            </h4>
            <div>
              <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-4">Herramientas e infraestructura avalada</label>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div 
                  v-for="herramienta in herramientasOpciones" 
                  :key="herramienta"
                  @click="toggleHerramienta(herramienta)"
                  class="flex items-center gap-3 p-4 rounded-xl border-2 cursor-pointer select-none transition-all duration-150"
                  :class="form.herramientas.includes(herramienta) ? 'bg-orange-50/40 border-[#C85F10] ring-4 ring-orange-500/5' : 'bg-white border-slate-100 hover:border-slate-200'"
                >
                  <div class="w-5 h-5 rounded-md border flex items-center justify-center transition-all pointer-events-none"
                    :class="form.herramientas.includes(herramienta) ? 'bg-[#C85F10] border-[#C85F10] text-white' : 'border-slate-300 bg-slate-50'">
                    <svg v-if="form.herramientas.includes(herramienta)" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                  </div>
                  <span class="text-sm font-bold text-slate-700 pointer-events-none">{{ herramienta }}</span>
                </div>
              </div>
            </div>
          </div>

          <div class="pt-6 border-t border-slate-100 flex items-center justify-between mt-8">
            <button type="button" @click="prevStep" class="px-5 py-3 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition-all">
              {{ currentStep === 1 ? 'Regresar a lista' : 'Atrás' }}
            </button>
            <button type="submit" class="bg-slate-900 text-white px-6 py-3 rounded-xl font-bold text-sm shadow-md hover:bg-slate-800 transition-all flex items-center gap-2">
              <span>{{ currentStep === 4 ? 'Confirmar y Guardar' : 'Continuar' }}</span>
              <svg v-if="currentStep < 4" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </div>

        </form>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import axios from 'axios'

const currentView = ref('list')
const currentStep = ref(1)
const textoBusqueda = ref('')

// El array ahora inicia vacío y se llena con Mongo
const services = ref([])
const cargando = ref(true)

const cargarColaboradores = async () => {
  try {
    const respuesta = await axios.get('http://127.0.0.1:8000/api/colaboradores')
    
    // Mapeamos los datos de MongoDB para que encajen con tu tabla
    services.value = respuesta.data.map(colab => {
      // ESTA ES LA CLAVE: Extraemos el ID sin importar cómo lo formatee Laravel/Mongo
      const idReal = colab.id || (colab._id && colab._id.$oid ? colab._id.$oid : colab._id);

      return {
        id: idReal, // Ahora Vue jamás perderá el identificador
        nombre: colab.nombre_completo,
        correo: colab.email,
        oficio: colab.especialidades && colab.especialidades.length > 0 ? colab.especialidades[0] : 'General',
        subcategoria: colab.subcategoria || 'Servicios',
        estado: colab.estado || 'PENDIENTE',
        documentacion: colab.documentacion || 'En revisión',
        quejas: colab.quejas || 0,
        registro: colab.created_at ? new Date(colab.created_at).toLocaleDateString('es-ES') : new Date().toLocaleDateString('es-ES'),
        tipoTarifa: colab.tipoTarifa || 'Por hora',
        precioUnidad: colab.precioUnidad || 0,
        experiencia: colab.experiencia || '',
        descripcion: colab.descripcion || '',
        herramientas: colab.herramientas || []
      }
    })
  } catch (error) {
    console.error("Error al cargar colaboradores:", error)
  } finally {
    cargando.value = false
  }
}

onMounted(() => {
  cargarColaboradores()
})

const form = reactive({
  id: null,
  nombre: '',
  correo: '',
  oficio: 'Carpintería',
  subcategoria: '',
  tipoTarifa: 'Por hora',
  precioUnidad: '',
  experiencia: '',
  descripcion: '',
  herramientas: [],
  estado: 'PENDIENTE',
  documentacion: 'En revisión',
  quejas: 0,
  registro: new Date().toLocaleDateString('es-ES')
})

const oficiosDisponibles = ['Carpintería', 'Plomería', 'Electricidad', 'Albañilería', 'Soporte Técnico']
const herramientasOpciones = ['Herramientas manuales', 'Herramientas eléctricas', 'Equipo de Protección (EPP)', 'Vehículo propio', 'Andamios / Escaleras', 'Multímetro / Probadores']

const totalVerificados = computed(() => {
  return services.value.filter(s => s.estado === 'VERIFICADO' || s.estado === 'ACTIVO').length
})

const totalQuejas = computed(() => {
  return services.value.reduce((acc, s) => acc + s.quejas, 0)
})

const estiloProgreso = computed(() => {
  const porcentaje = (currentStep.value / 4) * 100
  return { width: `${porcentaje}%` }
})

const serviciosFiltrados = computed(() => {
  const query = textoBusqueda.value.toLowerCase().trim()
  if (!query) return services.value
  return services.value.filter(item => 
    item.nombre.toLowerCase().includes(query) || 
    item.oficio.toLowerCase().includes(query)
  )
})

const openForm = (serviceToEdit = null) => {
  currentStep.value = 1
  if (serviceToEdit) {
    const clone = JSON.parse(JSON.stringify(serviceToEdit))
    if (clone.experience && !clone.experiencia) {
      clone.experiencia = clone.experience
    }
    Object.assign(form, clone)
  } else {
    Object.assign(form, {
      id: null, nombre: '', correo: '', oficio: 'Carpintería', subcategoria: '',
      tipoTarifa: 'Por hora', precioUnidad: '', experiencia: '', descripcion: '',
      herramientas: [], estado: 'PENDIENTE', documentacion: 'En revisión', quejas: 0,
      registro: new Date().toLocaleDateString('es-ES')
    })
  }
  currentView.value = 'form'
}

const toggleHerramienta = (herramienta) => {
  const index = form.herramientas.indexOf(herramienta)
  if (index > -1) form.herramientas.splice(index, 1)
  else form.herramientas.push(herramienta)
}

const nextStep = () => {
  if (currentStep.value < 4) currentStep.value++
  else saveService()
}

const prevStep = () => {
  if (currentStep.value > 1) currentStep.value--
  else currentView.value = 'list'
}

// Función actualizada con Axios para CREAR (POST) o ACTUALIZAR (PUT)
const saveService = async () => {
  cargando.value = true
  try {
    if (form.id) {
      // ACTUALIZAR: Enviamos el ID al endpoint
      await axios.put(`http://127.0.0.1:8000/api/colaboradores/${form.id}`, form)
    } else {
      // CREAR: Nuevo registro
      await axios.post('http://127.0.0.1:8000/api/colaboradores', form)
    }
    
    // Recargamos la tabla de MongoDB
    await cargarColaboradores()
    currentView.value = 'list'
  } catch (error) {
    console.error("Error al guardar el colaborador:", error)
    alert("Hubo un problema al guardar los datos.")
  } finally {
    cargando.value = false
  }
}

// Función actualizada con Axios para ELIMINAR (DELETE)
const eliminarService = async (id) => {
  if (confirm('¿Estás seguro de que deseas eliminar permanentemente a este colaborador?')) {
    cargando.value = true
    try {
      await axios.delete(`http://127.0.0.1:8000/api/colaboradores/${id}`)
      
      // Recargamos la tabla de MongoDB
      await cargarColaboradores()
    } catch (error) {
      console.error("Error al eliminar el colaborador:", error)
      alert("Hubo un problema al intentar eliminar el registro.")
    } finally {
      cargando.value = false
    }
  }
}
</script>

<style scoped>
.animate-fade-in {
  animation: fadeIn 0.2s ease-out forwards;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(4px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>