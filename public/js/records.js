/* Consistent record lists and contextual actions across the clinic. */
(() => {
    const {pair,link,actions,badge,money,date} = UI;
    const id = value => encodeURIComponent(String(value));
    const isStaff = () => ['administrador','odontologo'].includes(window.USER_ROLE);
    UI.renderers = {
        paciente: p => [pair(link(p.nompaciente, '/historial-clinico/'+id(p.idpaciente)), 'Ficha #'+p.idpaciente), p.dni ?? p.Dni, pair(p.telefono, p.correo), actions([
            {label:'Ver historial', href:'/historial-clinico/'+id(p.idpaciente)},
            {label:'Editar paciente',run:()=>editarPaciente(p.idpaciente)},
            {label:'Eliminar paciente',danger:true,run:()=>eliminarPaciente(p.idpaciente)}
        ])],
        cita: c => [pair(c.paciente?.nompaciente || c.idpaciente, c.idcita), pair(date(c.fecha),(c.hora||'').slice(0,5)), c.odontologo?.nomodontologo || c.idodontologo, badge(c.estado), actions([
            {label:'Editar cita',run:()=>editarCita(c.idcita)},
            !['cancelada','atendido'].includes(c.estado) && {label:'Reprogramar',run:()=>abrirReprogramar(c.idcita)},
            !['cancelada','atendido'].includes(c.estado) && {label:'Cancelar cita',danger:true,run:()=>cancelarCita(c.idcita)},
            isStaff() && {label:'Eliminar registro',danger:true,run:()=>eliminarCita(c.idcita)}
        ])],
        odontologo: o => [pair(o.nomodontologo,o.idodontologo),o.especialidad,o.telefono,money(o.tarifa),actions([
            {label:'Editar odontólogo',run:()=>editarOdontologo(o.idodontologo)},
            {label:'Eliminar odontólogo',danger:true,run:()=>eliminarOdontologo(o.idodontologo)}
        ])],
        tratamiento: t => [pair(t.descripcion,t.idtratamiento+' · Cita '+t.idcita),t.cita?.paciente?.nompaciente,t.tipo_tratamiento || 'General',money(t.costo),actions([
            {label:'Editar tratamiento',run:()=>editarTratamiento(t.idtratamiento)},
            {label:'Eliminar tratamiento',danger:true,run:()=>eliminarTratamiento(t.idtratamiento)}
        ])],
        pago: p => [pair(p.tratamiento?.cita?.paciente?.nompaciente,p.idpago),pair(p.tratamiento?.descripcion,'Cuota '+p.cuota),date(p.fecha),p.metodo_pago || 'Efectivo',money(p.importe),actions([
            {label:'Ver comprobante',href:'/pagos/'+id(p.idpago)+'/comprobante',newTab:true},
            {label:'Descargar PDF',href:'/pagos/'+id(p.idpago)+'/comprobante/pdf',newTab:true},
            isStaff() && {label:'Editar pago',run:()=>editarPago(p.idpago)},
            isStaff() && {label:'Eliminar pago',danger:true,run:()=>eliminarPago(p.idpago)}
        ])],
        usuario: u => [pair(u.name,u.email),badge(u.rol),u.odontologo?.nomodontologo || u.paciente?.nompaciente || 'Sin vínculo',date(u.created_at),actions([
            {label:'Editar usuario',run:()=>editarUsuario(u.id)},
            {label:'Eliminar usuario',danger:true,run:()=>eliminarUsuario(u.id)}
        ])]
    };
    const states = new WeakMap();
    UI.paged = async (tbody, endpoint, input, render, loaded) => {
        let state=states.get(tbody);
        if(!state){
            state={page:1,sequence:0}; states.set(tbody,state);
            state.load = async () => UI.loadTable(tbody, async () => {
                const sequence=++state.sequence;
                const params=new URLSearchParams({page:state.page,per_page:12,q:input.value});
                const result=await UI.json(endpoint+'?'+params);
                if(sequence!==state.sequence)return;
                if(state.page>result.last_page){state.page=result.last_page;return state.load();}
                loaded?.(result);
                UI.table(tbody,result.data,render);
                UI.footer(tbody,result.total,result.current_page,result.last_page,12,next=>{state.page=next;state.load();});
            });
            let timer;
            input.addEventListener('input',()=>{clearTimeout(timer);state.sequence++;timer=setTimeout(()=>{state.page=1;state.load();},250);});
        }
        return state.load();
    };
})();
