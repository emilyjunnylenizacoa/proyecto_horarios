import KPICard from "./KPICard";

export default function KPIGrid({ kpis }) {

    return (

        <section>

            <div className="flex items-center justify-between mb-5">

                <div>

                    <h2 className="text-2xl font-bold text-slate-800">

                        Indicadores Académicos

                    </h2>

                    <p className="text-slate-500">

                        Resumen generado por el módulo React.

                    </p>

                </div>

            </div>

            <div className="grid gap-5 md:grid-cols-2 xl:grid-cols-4">

                {

                    kpis.map((item) => (

                        <KPICard

                            key={item.title}

                            title={item.title}

                            value={item.value}

                            icon={item.icon}

                            color={item.color}

                            subtitle={item.subtitle}

                        />

                    ))

                }

            </div>

        </section>

    );

}