import ComputerComponent from "./components/ComputerComponent.vue";
import ComputerProblemComponent from "./components/ComputerProblemComponent.vue";
import ComputerSolutionComponent from "./components/ComputerSolutionComponent.vue";
import ConditionerComponent from "./components/ConditionerComponent.vue";
import PhoneComponent from "./components/PhoneComponent.vue";
import PhoneProblemComponent from "./components/PhoneProblemComponent.vue";
import PhoneSolutionComponent from "./components/PhoneSolutionComponent.vue";
import PrinterComponent from "./components/PrinterComponent.vue";
import TabletComponent from "./components/TabletComponent.vue";

export const routes = [
    {
        path: '/printers',
        component: PrinterComponent
    },
    {
        path: '/computers',
        component: ComputerComponent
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
        path: '/problems',
        component: PhoneProblemComponent
    },
    {
        path: '/solutions',
        component: PhoneSolutionComponent
    },
    {
        path: '/conditioners',
        component: ConditionerComponent
    },
    {
        path: '/tablets',
        component: TabletComponent
    }
]