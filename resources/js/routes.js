import ComputerComponent from "./components/ComputerComponent.vue";
import ComputerProblemComponent from "./components/ComputerProblemComponent.vue";
import ComputerSolutionComponent from "./components/ComputerSolutionComponent.vue";
import ConditionerComponent from "./components/ConditionerComponent.vue";
import ConditionerProblemComponent from "./components/ConditionerProblemComponent.vue";
import ConditionerSolutionComponent from "./components/ConditionerSolutionComponent.vue";
import PhoneComponent from "./components/PhoneComponent.vue";
import PhoneProblemComponent from "./components/PhoneProblemComponent.vue";
import PhoneSolutionComponent from "./components/PhoneSolutionComponent.vue";
import PrinterComponent from "./components/PrinterComponent.vue";
import PrinterProblems from "./components/PrinterProblems.vue";
import TabletComponent from "./components/TabletComponent.vue";
import PrinterSolutions from "./components/PrinterSolutions.vue";

export const routes = [
    {
        path: "/printers",
        component: PrinterComponent,

    },
    {
        path: "/printers/problems",
        component: PrinterProblems,
    },
    {
        path: "/printers/solutions",
        component: PrinterSolutions,

    },
    {
        path: "/computers",
        component: ComputerComponent,
    },
    {
        path: '/computer/problems',
        component: ComputerProblemComponent,
    },
    {
        path: '/computer/solutions',
        component: ComputerSolutionComponent,
    },
    {
        path: '/phones',
        component: PhoneComponent

    },
    {
        path: "/phones",
        component: PhoneComponent,
    },
    {
        path: '/phones/problems',
        component: PhoneProblemComponent
    },
    {
        path: '/phones/solutions',
        component: PhoneSolutionComponent
    },
    {
        path: "/conditioners",
        component: ConditionerComponent,
    },
    {
        path: "/conditioners/problems",
        component: ConditionerProblemComponent,
    },
    {
        path: "/conditioners/solutions",
        component: ConditionerSolutionComponent,
    },

    {
        path: "/tablets",
        component: TabletComponent,
    },
];
