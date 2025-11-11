import ComputerComponent from "./components/ComputerComponent.vue";
import ComputerProblemComponent from "./components/ComputerProblemComponent.vue";
import ComputerSolutionComponent from "./components/ComputerSolutionComponent.vue";
import ComputerRequestComponent from "./components/ComputerRequestComponent.vue";

import ConditionerComponent from "./components/ConditionerComponent.vue";
import ConditionerProblemComponent from "./components/ConditionerProblemComponent.vue";
import ConditionerRequestComponent from "./components/ConditionerRequestComponent.vue";
import ConditionerSolutionComponent from "./components/ConditionerSolutionComponent.vue";

import PhoneComponent from "./components/PhoneComponent.vue";
import PhoneProblemComponent from "./components/PhoneProblemComponent.vue";
import PhoneSolutionComponent from "./components/PhoneSolutionComponent.vue";
import PhoneRequestComponent from "./components/PhoneRequestComponent.vue";

import PrinterComponent from "./components/PrinterComponent.vue";
import PrinterProblems from "./components/PrinterProblems.vue";
import PrinterSolutions from "./components/PrinterSolutions.vue";
import PrinterRequestComponent from "./components/PrinterRequestComponent.vue";

import LaptopComponent from "./components/LaptopComponent.vue";
import LaptopProblemComponent from "./components/LaptopProblemComponent.vue";
import LaptopSolutionComponent from "./components/LaptopSolutionComponent.vue";
import LaptopRequestComponent from './components/LaptopRequestComponent.vue';


import TabletComponent from "./components/TabletComponent.vue";

export const routes = [
    // PRINTERS
    { path: "/printers", component: PrinterComponent },
    { path: "/printers/problems", component: PrinterProblems },
    { path: "/printers/solutions", component: PrinterSolutions },
    { path: "/printers/requests", component: PrinterRequestComponent },

    // COMPUTERS
    { path: "/computers", component: ComputerComponent },
    { path: "/computers/problems", component: ComputerProblemComponent },
    { path: "/computers/solutions", component: ComputerSolutionComponent },
    { path: "/computers/requests", component: ComputerRequestComponent },

    // PHONES
    { path: "/phones", component: PhoneComponent },
    { path: "/phones/problems", component: PhoneProblemComponent },
    { path: "/phones/solutions", component: PhoneSolutionComponent },
    { path: "/phones/requests", component: PhoneRequestComponent },

    // CONDITIONERS
    { path: "/conditioners", component: ConditionerComponent },
    { path: "/conditioners/problems", component: ConditionerProblemComponent },
    { path: "/conditioners/solutions", component: ConditionerSolutionComponent },
    { path: "/conditioners/requests", component: ConditionerRequestComponent },

    // LAPTOPS
    { path: "/laptops", component: LaptopComponent },
    { path: "/laptops/problems", component: LaptopProblemComponent },
    { path: "/laptops/solutions", component: LaptopSolutionComponent },
    { path: '/laptops/requests', component: LaptopRequestComponent },


    // TABLETS
    { path: "/tablets", component: TabletComponent },
];
