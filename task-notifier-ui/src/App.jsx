import { useState, useEffect, useCallback } from 'react'
import axios from 'axios'

const API_URL = 'http://127.0.0.1:8000/api/tasks'

function App() {
  const [tasks, setTasks] = useState([])
  const [title, setTitle] = useState('')
  const [description, setDescription] = useState('')

  // 1. fetchTasks debe ser estable para poder usarse en el useEffect
  const fetchTasks = useCallback(async () => {
    try {
      const res = await axios.get(API_URL)
      setTasks(res.data)
    } catch (error) {
      console.error("Error al conectar con la API de Laravel:", error)
    }
  }, [])

  // 2. addTask: no necesita useCallback porque se dispara por un evento (onSubmit)
  const addTask = async (e) => {
    e.preventDefault()
    try {
      await axios.post(API_URL, { title, description })
      setTitle('')
      setDescription('')
      fetchTasks()
    } catch (error) {
      // Corregido el alert (solo acepta un string)
      alert(error, "Error al crear la tarea. Revisa que Laravel esté encendido.")
    }
  }

  // 3. completeTask y deleteTask: las estabilizamos por buena práctica
  const completeTask = useCallback(async (id) => {
    try {
      await axios.patch(`${API_URL}/${id}/done`)
      fetchTasks()
    } catch (error) {
      console.error("Error al completar la tarea:", error)
    }
  }, [fetchTasks]) // Depende de fetchTasks

  const deleteTask = useCallback(async (id) => {
    if (!window.confirm("¿Seguro que quieres borrar esta tarea?")) return
    try {
      await axios.delete(`${API_URL}/${id}`)
      fetchTasks()
    } catch (error) {
      console.error("Error al eliminar la tarea:", error)
    }
  }, [fetchTasks])

  // 4. CICLO DE VIDA: Ahora sí es seguro
  // --- 3. CICLO DE VIDA ---
  useEffect(() => {
    const initApp = async () => {
      await fetchTasks();
    };

    initApp();
  }, [fetchTasks]); // fetchTasks es estable gracias al useCallback que ya tienes

  return (
    <div className="min-h-screen bg-gray-950 text-gray-100 p-6 md:p-12 font-sans">
      <div className="max-w-4xl mx-auto">
        {/* Tu JSX se mantiene igual, está perfecto visualmente */}
        <header className="mb-12 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-800 pb-8">
          <div>
            <h1 className="text-4xl font-black text-indigo-500 tracking-tight">
              TASK NOTIFIER <span className="text-white font-light text-2xl">PRO</span>
            </h1>
            <p className="text-gray-400 mt-2 font-medium">Arquitectura Hexagonal + React + n8n</p>
          </div>
          <div className="flex items-center gap-3 bg-gray-900 p-3 rounded-xl border border-gray-800">
            <div className="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
            <span className="text-sm font-bold text-gray-300">API Laravel Online</span>
          </div>
        </header>

        <section className="mb-12">
          <form onSubmit={addTask} className="bg-gray-900 p-8 rounded-2xl border border-gray-800 shadow-2xl">
            <h2 className="text-xl font-bold mb-6 flex items-center gap-2">
              <span className="text-indigo-500 text-2xl">+</span> Nueva Tarea
            </h2>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div className="space-y-2">
                <label className="text-xs uppercase tracking-widest text-gray-500 font-bold">Título</label>
                <input
                  className="w-full bg-gray-800 border border-gray-700 p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all"
                  placeholder="Ej: Pagar el servidor..."
                  value={title}
                  onChange={(e) => setTitle(e.target.value)}
                  required
                />
              </div>
              <div className="space-y-2">
                <label className="text-xs uppercase tracking-widest text-gray-500 font-bold">Descripción</label>
                <input
                  className="w-full bg-gray-800 border border-gray-700 p-4 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all"
                  placeholder="Detalles adicionales..."
                  value={description}
                  onChange={(e) => setDescription(e.target.value)}
                />
              </div>
            </div>
            <button type="submit" className="mt-8 w-full bg-indigo-600 hover:bg-indigo-500 text-white font-black py-4 rounded-xl transition-all transform hover:scale-[1.01] active:scale-[0.99] shadow-lg shadow-indigo-900/20">
              GUARDAR Y NOTIFICAR A TELEGRAM 🚀
            </button>
          </form>
        </section>

        <section className="space-y-4">
          <h2 className="text-2xl font-bold mb-6 text-gray-400">Panel de Control</h2>
          {tasks.length === 0 && (
            <div className="text-center py-20 bg-gray-900/50 rounded-2xl border-2 border-dashed border-gray-800">
              <p className="text-gray-500 text-lg">No hay tareas pendientes. ¡Buen trabajo!</p>
            </div>
          )}
          {tasks.map(task => (
            <div key={task.id} className={`flex items-center justify-between p-6 rounded-2xl border transition-all duration-300 ${task.status === 'done' ? 'bg-gray-900/40 border-gray-800 opacity-60' : 'bg-gray-900 border-gray-800 hover:border-indigo-500/50 shadow-xl'}`}>
              <div className="flex-1">
                <h3 className={`text-xl font-bold ${task.status === 'done' ? 'line-through text-gray-600' : 'text-white'}`}>{task.title}</h3>
                <p className="text-gray-500 mt-1">{task.description}</p>
              </div>
              <div className="flex gap-3 ml-4">
                {task.status !== 'done' && (
                  <button onClick={() => completeTask(task.id)} className="bg-green-500/10 hover:bg-green-500 text-green-500 hover:text-white p-3 rounded-xl transition-all border border-green-500/20">✅</button>
                )}
                <button onClick={() => deleteTask(task.id)} className="bg-red-500/10 hover:bg-red-600 text-red-500 hover:text-white p-3 rounded-xl transition-all border border-red-500/20">🗑️</button>
              </div>
            </div>
          ))}
        </section>
      </div>
    </div>
  )
}

export default App
