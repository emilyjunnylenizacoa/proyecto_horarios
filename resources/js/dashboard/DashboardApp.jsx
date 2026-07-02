import React from "react";
import { createRoot } from "react-dom/client";

import KPIGrid from "./components/KPIGrid";

function DashboardApp() {

    const data = window.dashboardData;
    
    const kpis = [

        {
            title: "Materias",
            value: 28,
            icon: "📚",
            color: "bg-purple-500",
            subtitle: "Registradas en el sistema",
        },

        {
            title: "Docentes",
            value: 15,
            icon: "👨‍🏫",
            color: "bg-emerald-500",
            subtitle: "Docentes activos",
        },

        {
            title: "Aulas",
            value: 12,
            icon: "🏫",
            color: "bg-rose-500",
            subtitle: "Disponibles",
        },

        {
            title: "Horarios",
            value: 52,
            icon: "🗓️",
            color: "bg-cyan-500",
            subtitle: "Programados",
        },

    ];

    return (

        <div className="mt-10">

            <KPIGrid kpis={kpis} />

        </div>

    );

}

const container = document.getElementById("dashboard-react");

if (container) {

    createRoot(container).render(<DashboardApp />);

}